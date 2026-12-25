/* Admin-only on-page editor. Public pages never load this bundle. */
(() => {
    'use strict';
    const stateNode = document.getElementById('tc-cms-state');
    const root = document.getElementById('tc-cms-root');
    if (!stateNode || !root) return;
    const boot = JSON.parse(stateNode.textContent);
    const editing = boot.mode === 'edit';
    if (editing) document.body.classList.add('cms-editing');
    let state, changes = {}, bases = {}, draftVersion = 0, selected = null;
    let timer = 0, saving = Promise.resolve(), lastInput = 0, lastField = null;
    let history = [{}], historyIndex = 0, labelFrame = 0, quitting = false, lastSaved = '{}', busy = false;
    const encoder = new TextEncoder();
    const nodesFor = id => [...document.querySelectorAll('[data-cms-id]')].filter(n => n.dataset.cmsId === id);
    const boundNodes = () => [...document.querySelectorAll('[data-cms-bindings]')];
    const isUi = node => Boolean(node.closest && node.closest('[data-cms-ui]'));
    const clone = value => Object.assign({}, value);
    root.innerHTML = '<div class="cms-bar" role="region" aria-label="Website editing controls">' +
        '<a class="cms-bar-brand" href="/admin/">TC <span>Editor</span></a>' +
        '<span class="cms-mode"></span><span class="cms-save-status" role="status" aria-live="polite">Loading your content…</span>' +
        '<div class="cms-bar-actions">' +
        '<button type="button" data-command="edit" class="cms-button">Edit page</button>' +
        '<button type="button" data-command="undo" class="cms-button cms-edit-only" title="Undo (Ctrl/⌘ Z)">↶</button>' +
        '<button type="button" data-command="redo" class="cms-button cms-edit-only" title="Redo (Ctrl/⌘ Shift Z)">↷</button>' +
        '<button type="button" data-command="fields" class="cms-button">Fields &amp; tags</button>' +
        '<button type="button" data-command="preview" class="cms-button cms-edit-only">Preview</button>' +
        '<button type="button" data-command="publish" class="cms-button cms-primary">Save &amp; publish</button>' +
        '<button type="button" data-command="cancel" class="cms-button">Cancel</button>' +
        '</div></div>' +
        '<aside class="cms-inspector" aria-label="Content inspector" hidden>' +
        '<div class="cms-inspector-heading"><strong>Content &amp; tags</strong><button type="button" data-command="close-panel" class="cms-icon-button" aria-label="Close inspector">×</button></div>' +
        '<label class="cms-tag-toggle"><input type="checkbox" id="cms-show-tags" checked> Show HTML tags</label>' +
        '<label class="cms-search-label">Find text or a tag<input type="search" id="cms-field-search" placeholder="Search headings, paragraphs, links…"></label>' +
        '<select id="cms-field-picker" size="7" aria-label="Editable fields"></select>' +
        '<div class="cms-field-info"><span class="cms-field-tag"></span><span class="cms-scope"></span></div>' +
        '<p class="cms-field-name"></p><label class="cms-value-label">Content<textarea id="cms-field-value" rows="5"></textarea></label>' +
        '<div class="cms-format"><button type="button" data-format="strong" class="cms-button" aria-label="Bold"><b>B</b></button><button type="button" data-format="em" class="cms-button" aria-label="Italic"><i>I</i></button><button type="button" data-format="a" class="cms-button">Link</button></div>' +
        '<p class="cms-inspector-help">Click text on the page to edit it. Tags describe its HTML structure; the existing heading levels stay in place.</p>' +
        '<button type="button" data-command="history" class="cms-button">Revision history</button>' +
        '<div class="cms-revisions" hidden></div></aside>' +
        '<div class="cms-tag-layer" aria-hidden="true"></div>' +
        '<div class="cms-message" role="alert" hidden></div>' +
        '<dialog class="cms-link-dialog"><form method="dialog"><h2>Edit link</h2><label>Link URL<input type="text" inputmode="url" id="cms-link-url" placeholder="https:// or /page/"></label><div><button value="cancel" class="cms-button">Cancel</button><button value="save" class="cms-button cms-primary">Apply link</button></div></form></dialog>';
    const $ = selector => root.querySelector(selector);
    const status = $('.cms-save-status');
    const panel = $('.cms-inspector');
    const picker = $('#cms-field-picker');
    const valueInput = $('#cms-field-value');
    const message = $('.cms-message');
    $('.cms-mode').textContent = editing ? 'Editing' : boot.mode === 'preview' ? 'Private preview' : 'Admin';
    root.classList.toggle('cms-is-editing', editing);
    $('[data-command="edit"]').textContent = boot.mode === 'preview' ? 'Edit again' : 'Edit page';
    $('[data-command="edit"]').hidden = editing;
    $('[data-command="cancel"]').textContent = editing || boot.mode === 'preview' ? 'Cancel' : 'Exit editor';
    let savedRange = null;

    function showError(error) {
        message.textContent = error.message || String(error);
        if (error.status === 401 || error.status === 403) {
            const login = document.createElement('a');
            login.href = '/admin/login/?return=' + encodeURIComponent(location.pathname + '?edit=1');
            login.target = '_blank'; login.rel = 'noopener noreferrer';
            login.className = 'cms-button'; login.textContent = 'Sign in again';
            const retry = document.createElement('button'); retry.type = 'button'; retry.className = 'cms-button'; retry.textContent = 'Retry saved session';
            retry.addEventListener('click', async () => {
                if (busy || retry.disabled) return;
                retry.disabled = true;
                try {
                    const fresh = await request('state');
                    if (!state) { location.reload(); return; }
                    if (busy) return;
                    if (fresh.draftVersion !== draftVersion) throw new Error('This draft changed in another tab. Copy your unsaved text before reloading to review it.');
                    boot.csrf = fresh.csrf; clearError(); await saveDraft();
                } catch (problem) { showError(problem); }
                finally { retry.disabled = false; }
            });
            message.append(' ', login, ' ', retry);
        }
        message.hidden = false;
        status.textContent = 'Changes need attention';
    }
    function clearError() { message.hidden = true; }
    async function request(action, data) {
        const url = '/admin/api.php?page=' + encodeURIComponent(boot.page) + '&action=' + encodeURIComponent(action);
        const controller = new AbortController();
        const timeout = setTimeout(() => controller.abort(), 30000);
        const options = {credentials: 'same-origin', cache: 'no-store', signal: controller.signal};
        if (data) {
            options.method = 'POST';
            options.headers = {'Content-Type': 'application/json', 'X-CMS-CSRF': boot.csrf};
            options.body = JSON.stringify({action, ...data});
        }
        let response, result;
        try {
            response = await fetch(url, options);
            result = await response.json();
        } catch {
            throw new Error('The server could not confirm this request. Your draft is kept on this page. Check the connection and retry.');
        } finally {
            clearTimeout(timeout);
        }
        if (!response.ok || !result?.ok || !result.data) {
            const error = new Error(result?.error || 'The editor could not complete this request.');
            error.status = response.status;
            throw error;
        }
        return result.data;
    }
    function current(id) { return Object.prototype.hasOwnProperty.call(changes,id) ? changes[id] : state.values[id]; }
    function validLink(value) {
        if (!value || /[\\\u0000-\u0020\u007f]/.test(value)) return false;
        if (/^(\/(?!\/)|#|mailto:.|tel:.)/i.test(value)) return true;
        if (!/^https?:\/\/[^/]/i.test(value)) return false;
        try {
            const url = new URL(value);
            return !url.username && !url.password;
        } catch {
            return false;
        }
    }
    function render(id, value, origin = null) {
        const field = state.fields[id];
        if (!field) return;
        nodesFor(id).forEach(node => {
            if (node === origin) return;
            if (value === field.seed && field.variants?.[node.dataset.cmsVariant] !== undefined) {
                node.innerHTML = field.variants[node.dataset.cmsVariant];
            } else if (field.kind === 'rich') node.innerHTML = cleanHtml(value);
            else node.textContent = value;
        });
        for (const node of boundNodes()) {
            const bindings = JSON.parse(node.dataset.cmsBindings);
            for (const [attribute, key] of Object.entries(bindings)) {
                if (key !== id) continue;
                if (attribute === 'href' && !validLink(value)) node.removeAttribute('href');
                else node.setAttribute(attribute, attribute === 'aria-label' && field.kind === 'rich' ? htmlText(value) : value);
            }
        }
    }
    function updateStatus() {
        const count = Object.keys(changes).length;
        const globalCount = Object.keys(changes).filter(id=>state.fields[id]?.scope.startsWith('global.')).length;
        status.textContent = count ? count + ' change' + (count===1?'':'s') + (globalCount ? ' · ' + globalCount + ' site-wide' : '') : 'No unpublished changes';
        $('[data-command="publish"]').disabled = count === 0 || boot.mode === 'view' || busy;
        $('[data-command="undo"]').disabled = historyIndex === 0;
        $('[data-command="redo"]').disabled = historyIndex >= history.length - 1;
    }
    function pushHistory(id, group) {
        const now = performance.now();
        if (group && id === lastField && now-lastInput < 500 && historyIndex > 0 && historyIndex === history.length-1) history[historyIndex] = clone(changes);
        else {
            history = history.slice(0,historyIndex+1);
            history.push(clone(changes));
            if (history.length>100) history.shift();
            historyIndex = history.length-1;
        }
        lastInput = now;
        lastField = id;
    }
    function setValue(id, value, origin, group = false) {
        const field = state.fields[id];
        if (busy || !field) return;
        if (value === state.values[id]) delete changes[id]; else changes[id] = value;
        // Mirror shared desktop/mobile bindings without moving the active caret.
        render(id, value, origin);
        if (selected === id && document.activeElement !== valueInput) valueInput.value = value;
        pushHistory(id, group);
        clearError(); updateStatus(); scheduleLabels();
        clearTimeout(timer); timer = setTimeout(saveDraft,800);
    }
    async function saveDraft() {
        clearTimeout(timer);
        if (!state || !editing) return true;
        const values = clone(changes);
        const baseValues = clone(bases);
        saving = saving.then(async()=>{
            const signature = JSON.stringify(values);
            if (signature === lastSaved) return true;
            for (const [id, value] of Object.entries(values)) {
                const field = state.fields[id];
                if (!field) throw new Error('The editable fields changed. Copy your unsaved text before reloading.');
                if (encoder.encode(value).length > field.max) throw new Error('This field is too long. Shorten it before publishing.');
                if (field.kind === 'url' && !validLink(value)) throw new Error('Enter a valid website URL or /page/ link.');
            }
            status.textContent = 'Saving private draft…';
            const result = await request('draft',{changes:values,bases:baseValues,draftVersion});
            draftVersion = result.draftVersion;
            lastSaved = signature;
            updateStatus();
            if (JSON.stringify(changes)===signature) {
                clearError();
                status.textContent += ' · draft saved';
            }
            return true;
        }).catch(error=>{showError(error);return false;});
        return saving;
    }
    function restoreHistory(index) {
        if (index<0 || index>=history.length) return;
        const ids = new Set([...Object.keys(changes),...Object.keys(history[index])]);
        historyIndex=index; changes=clone(history[index]);
        ids.forEach(id=>render(id,current(id)));
        if(selected)valueInput.value=current(selected);
        lastField=null;updateStatus();scheduleLabels();clearTimeout(timer);timer=setTimeout(saveDraft,400);
    }
    function selectField(id, scroll = false) {
        if (busy || !state?.fields[id]) return;
        document.querySelectorAll('[data-cms-active]').forEach(n=>n.removeAttribute('data-cms-active'));
        selected=id;
        nodesFor(id).forEach(n=>n.dataset.cmsActive='true');
        const field=state.fields[id];
        $('.cms-field-tag').textContent=field.tag + (field.attribute?' · '+field.attribute:'');
        $('.cms-scope').textContent=field.scope.startsWith('global.')?'Site-wide':'This page';
        $('.cms-field-name').textContent=field.label;
        valueInput.value=current(id);
        valueInput.disabled=!editing;
        valueInput.maxLength=field.max;
        $('.cms-value-label').firstChild.textContent=field.kind==='rich'?'Paragraph HTML (safe formatting)':'Content';
        $('.cms-format').hidden=field.kind!=='rich'||!editing;
        picker.value=id;
        if(scroll) {
            const node=nodesFor(id).find(n=>n.getClientRects().length);
            if(node){node.scrollIntoView({block:'center',behavior:'instant'});if(editing)node.focus({preventScroll:true});}
        }
    }
    function populatePicker() {
        const term=$('#cms-field-search').value.toLowerCase();
        picker.replaceChildren();
        for(const [id,field]of Object.entries(state.fields)){
            if(term&&!([field.label,field.tag,current(id)].join(' ').toLowerCase().includes(term)))continue;
            const option=document.createElement('option');
            option.value=id;option.textContent=(field.scope.startsWith('global.')?'◇ ':'')+'['+field.tag+(field.attribute?' '+field.attribute:'')+'] '+field.label.replace(/^[^:]+: /,'');
            picker.append(option);
        }
        if(selected)picker.value=selected;
    }
    function scheduleLabels() {
        if(!editing||labelFrame)return;
        labelFrame=requestAnimationFrame(paintLabels);
    }
    function paintLabels() {
        labelFrame=0;const layer=$('.cms-tag-layer');layer.replaceChildren();
        if(!$('#cms-show-tags').checked)return;
        let count=0;
        for(const node of document.querySelectorAll('[data-cms-id]')){
            if(node.closest('head')||!node.getClientRects().length)continue;
            const rect=node.getBoundingClientRect();
            if(rect.bottom<0||rect.top>innerHeight||rect.right<0||rect.left>innerWidth||rect.width===0||count++>200)continue;
            const label=document.createElement('span');label.className='cms-tag';
            label.textContent=node.dataset.cmsTag;
            label.style.left=Math.max(2,Math.min(rect.left,innerWidth-120))+'px';
            label.style.top=Math.max(2,rect.top-19)+'px';
            layer.append(label);
        }
    }
    function activate() {
        if(!editing)return;
        document.documentElement.classList.add('home3d-paused');
        for(const node of document.querySelectorAll('[data-cms-id]')){
            if(node.closest('head'))continue;
            node.contentEditable='true';node.spellcheck=true;
            node.setAttribute('data-cms-editable','true');
        }
        document.querySelectorAll('#carouselWrap>.caroucel-link,.testimonials-grid>.testimonial-card').forEach(n=>{n.inert=false;n.removeAttribute('aria-hidden');});
        document.querySelectorAll('details.home3d-service-details').forEach(n=>n.open=true);
        document.querySelectorAll('svg').forEach(n=>{if(n.pauseAnimations)n.pauseAnimations();});
        document.dispatchEvent(new CustomEvent('tc:editor-mode',{detail:{active:true}}));
        scheduleLabels();
    }
    function insertText(value, rich = false) {
        const selection=getSelection();if(!selection.rangeCount)return;
        const range=selection.getRangeAt(0);range.deleteContents();
        const fragment=document.createDocumentFragment();
        const lines=(rich?value:value.replace(/\n/g,' ')).split('\n');
        lines.forEach((line,index)=>{if(index)fragment.append(document.createElement('br'));fragment.append(document.createTextNode(line));});
        const last=fragment.lastChild;range.insertNode(fragment);range.setStartAfter(last);range.collapse(true);selection.removeAllRanges();selection.addRange(range);
    }
    function htmlText(html) {
        const template = document.createElement('template'); template.innerHTML = html;
        return template.content.textContent;
    }
    function cleanHtml(html) {
        const template=document.createElement('template');template.innerHTML=html;
        const walk=node=>{
            if(node.nodeType===Node.TEXT_NODE)return document.createTextNode(node.textContent);
            if(node.nodeType!==Node.ELEMENT_NODE)return document.createDocumentFragment();
            const tag=node.tagName.toLowerCase();
            if(['script','style','iframe','svg','math','object','embed','template'].includes(tag))return document.createDocumentFragment();
            const allowed=['strong','em','b','i','u','s','br','a','code'].includes(tag);
            const next=allowed?document.createElement(tag):document.createDocumentFragment();
            if(tag==='a'){
                const href=node.getAttribute('href')||'';
                if (!validLink(href)) return document.createTextNode(node.textContent);
                next.setAttribute('href', href);
                if (node.getAttribute('target') === '_blank') {
                    next.setAttribute('target', '_blank');
                    next.setAttribute('rel', 'noopener noreferrer');
                }
            }
            for(const child of node.childNodes)next.append(walk(child));
            return next;
        };
        const result=document.createElement('div');for(const node of template.content.childNodes)result.append(walk(node));
        return result.innerHTML;
    }
    document.addEventListener('click',event=>{
        if(!editing||!state||busy||isUi(event.target))return;
        const field=event.target.closest('[data-cms-id],[data-cms-bindings]');
        if(!field)return;
        if(event.target.closest('a,button,summary'))event.preventDefault();
        event.stopImmediatePropagation();
        if(field.dataset.cmsId)selectField(field.dataset.cmsId);
        else {const bindings=JSON.parse(field.dataset.cmsBindings);selectField(bindings.alt||bindings.placeholder||bindings.href||bindings.content||Object.values(bindings)[0]);panel.hidden=false;}
    },true);
    document.addEventListener('input',event=>{
        if(!editing||!state||busy||isUi(event.target))return;
        const field=event.target.closest('[data-cms-id]');if(!field)return;
        const definition=state.fields[field.dataset.cmsId];
        setValue(field.dataset.cmsId,definition.kind==='rich'?cleanHtml(field.innerHTML):field.innerText,field,true);
    });
    document.addEventListener('paste',event=>{
        if(!editing||!state||busy||isUi(event.target))return;
        const field=event.target.closest('[data-cms-id]');if(!field)return;
        event.preventDefault();
        if (!event.clipboardData) return;
        insertText(event.clipboardData.getData('text/plain').replace(/\r/g,''),state.fields[field.dataset.cmsId].kind==='rich');
        field.dispatchEvent(new Event('input',{bubbles:true}));
    });
    document.addEventListener('drop',event=>{if(editing&&event.target.closest('[data-cms-id]'))event.preventDefault();});
    document.addEventListener('submit',event=>{if(editing&&!isUi(event.target)){event.preventDefault();event.stopImmediatePropagation();}},true);
    document.addEventListener('selectionchange',()=>{
        if (!editing || !state || busy) return;
        const selection=getSelection();if(!selection.rangeCount)return;
        const range=selection.getRangeAt(0);
        const parent=range.commonAncestorContainer.nodeType===1?range.commonAncestorContainer:range.commonAncestorContainer.parentElement;
        if(parent?.closest('[data-cms-id]'))savedRange=range.cloneRange();
    });
    document.addEventListener('keydown',event=>{
        if(!editing||!state||busy||isUi(event.target))return;
        if((event.ctrlKey||event.metaKey)&&event.key.toLowerCase()==='z'){event.preventDefault();restoreHistory(historyIndex+(event.shiftKey?1:-1));return;}
        const field=event.target.closest('[data-cms-id]');
        if(field&&event.key==='Enter'){
            event.preventDefault();
            if(state.fields[field.dataset.cmsId].kind==='rich'){
                const selection=getSelection();if(selection.rangeCount){const range=selection.getRangeAt(0);range.deleteContents();const br=document.createElement('br');range.insertNode(br);range.setStartAfter(br);range.collapse(true);selection.removeAllRanges();selection.addRange(range);}
            }else insertText(' ');
            field.dispatchEvent(new Event('input',{bubbles:true}));
        }
    });
    root.addEventListener('pointerdown',event=>{if(event.target.closest('[data-format]'))event.preventDefault();});
    function format(tag, href) {
        if(busy||!selected||!savedRange||state.fields[selected].kind!=='rich')return;
        const field=nodesFor(selected).find(n=>n.contains(savedRange.commonAncestorContainer));
        if(!field)return;
        const range=savedRange.cloneRange();if(range.collapsed)return;
        const fragment=range.extractContents();
        if(tag==='a')fragment.querySelectorAll('a').forEach(a=>a.replaceWith(...a.childNodes));
        const wrapper=document.createElement(tag);if(href)wrapper.setAttribute('href',href);
        wrapper.append(fragment);range.insertNode(wrapper);range.selectNodeContents(wrapper);getSelection().removeAllRanges();getSelection().addRange(range);
        setValue(selected,cleanHtml(field.innerHTML),field);savedRange=range.cloneRange();
    }
    function setBusy(active) {
        busy = active;
        document.body.classList.toggle('cms-busy', active);
        valueInput.disabled = active || !editing;
        document.querySelectorAll('[data-cms-editable]').forEach(node => {
            node.contentEditable = String(!active && editing);
        });
        updateStatus();
    }
    // Freeze editing before waiting for an in-flight autosave. A second click
    // or a late keystroke must not create another draft while navigating away.
    async function leavePage(command, revisionId) {
        if (busy || (command === 'publish' && !Object.keys(changes).length)) return;
        if (command === 'cancel' && boot.mode !== 'view' && Object.keys(changes).length &&
            !confirm('Discard this page’s private draft? Your live content stays as published.')) return;
        if (command === 'restore' && !confirm('Publish this previous version and discard this page’s private draft? A new revision will preserve the current version.')) return;
        setBusy(true);
        clearTimeout(timer);
        try {
            let destination = state.page.path;
            if (command === 'preview' || command === 'publish') {
                if (!await saveDraft()) return;
                if (command === 'preview') destination += '?edit=1&preview=1';
                else {
                    const result = await request('publish', {changes: clone(changes), bases, draftVersion});
                    status.textContent = 'Published ' + result.publishedAt;
                }
            } else {
                await saving;
                if (command === 'restore') await request('restore', {revisionId, bases, draftVersion});
                else if (boot.mode === 'view') await request('logout', {});
                else await request('discard', {draftVersion});
            }
            quitting = true;
            location.href = destination;
        } catch (error) {
            showError(error);
        } finally {
            if (!quitting) setBusy(false);
        }
    }
    root.addEventListener('click',async event=>{
        if (busy) return;
        const formatButton=event.target.closest('[data-format]');
        if(formatButton){if(formatButton.dataset.format==='a'){$('.cms-link-dialog').showModal();$('#cms-link-url').focus();}else format(formatButton.dataset.format);return;}
        const button=event.target.closest('[data-command]');if(!button||!state)return;
        const command=button.dataset.command;
        try{
            clearError();
            if(command==='edit'){quitting=true;location.href=state.page.path+'?edit=1';}
            if(command==='fields'){panel.hidden=!panel.hidden;if(!panel.hidden)populatePicker();}
            if(command==='close-panel')panel.hidden=true;
            if(command==='undo')restoreHistory(historyIndex-1);
            if(command==='redo')restoreHistory(historyIndex+1);
            if (['preview', 'publish', 'cancel'].includes(command)) await leavePage(command);
            if(command==='history'){
                const result=await request('history');const list=$('.cms-revisions');list.hidden=false;list.replaceChildren();
                for(const revision of result.history){
                    const row=document.createElement('div');row.className='cms-revision';
                    const text=document.createElement('span');text.textContent=revision.scope+' · revision '+revision.revision+' · '+revision.created_at;
                    const restore=document.createElement('button');restore.type='button';restore.className='cms-button';restore.textContent='Restore';
                    restore.addEventListener('click', () => leavePage('restore', Number(revision.id)));
                    row.append(text,restore);list.append(row);
                }
            }
        }catch(error){showError(error);}
    });
    $('.cms-link-dialog').addEventListener('close',()=>{
        if($('.cms-link-dialog').returnValue!=='save')return;
        const href=$('#cms-link-url').value.trim();
        if(!validLink(href)){showError(new Error('Enter a safe website URL or /page/ link.'));return;}
        format('a',href);
    });
    picker.addEventListener('change',()=>selectField(picker.value,true));
    $('#cms-field-search').addEventListener('input',populatePicker);
    $('#cms-show-tags').addEventListener('change',scheduleLabels);
    valueInput.addEventListener('input',()=>{
        if(!selected||!editing||busy)return;
        const value=state.fields[selected].kind==='rich'?cleanHtml(valueInput.value):valueInput.value;
        setValue(selected,value,valueInput,true);
    });
    window.addEventListener('scroll',scheduleLabels,{passive:true});
    window.addEventListener('resize',scheduleLabels,{passive:true});
    window.addEventListener('beforeunload',event=>{if(!quitting&&editing&&JSON.stringify(changes)!==lastSaved){event.preventDefault();event.returnValue='';}});
    request('state').then(data=>{
        state=data;bases=clone(data.draft?.bases||data.bases);draftVersion=data.draftVersion;
        changes=clone(data.draft?.changes||{});lastSaved=JSON.stringify(changes);
        history = Object.keys(changes).length ? [{}, clone(changes)] : [{}];
        historyIndex = history.length - 1;
        if(editing||boot.mode==='preview')for(const [id,value]of Object.entries(changes))render(id,value);
        activate();populatePicker();updateStatus();
        if(Object.keys(changes).length)status.textContent+=' · private draft';
    }).catch(error=>{showError(error);$('[data-command="publish"]').disabled=true;});
})();
