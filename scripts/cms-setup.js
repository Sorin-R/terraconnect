/* The invitation stays in the URL fragment, outside HTTP access/referrer logs. */
(() => {
    'use strict';
    const state = document.getElementById('cms-setup-state');
    const token = new URLSearchParams(location.hash.slice(1)).get('claim');
    if (!state || !token) return;
    history.replaceState(null, '', '/admin/setup/');
    if (!/^[a-f0-9]{64}$/.test(token)) return;
    const form = document.createElement('form');
    form.method = 'post'; form.action = '/admin/setup/'; form.hidden = true;
    for (const [name,value] of Object.entries({action:'claim',token,csrf:JSON.parse(state.textContent).csrf})) {
        const input = document.createElement('input'); input.type = 'hidden'; input.name = name; input.value = value; form.append(input);
    }
    document.body.append(form);
    form.submit();
})();
