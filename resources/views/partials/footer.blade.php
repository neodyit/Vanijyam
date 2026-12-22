<footer style="margin-top:auto;padding:14px 18px;border-top:1px solid #cbd5e1;background:#ffffff;color:#64748b;font-size:.78rem;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;">
    <span>&copy; {{ date('Y') }} <strong>{{ config('app.name', 'Vanijyam ERP') }}</strong>. All rights reserved.</span>
    <span>Multi-Company Accounting, Inventory, HR &amp; Compliance</span>
</footer>
<script>
let isFormDirty = false;
document.addEventListener('input', (e) => {
    if (e.target.closest('form[data-api]')) isFormDirty = true;
});
document.addEventListener('change', (e) => {
    if (e.target.closest('form[data-api]')) isFormDirty = true;
});
window.addEventListener('beforeunload', (e) => {
    if (isFormDirty) {
        e.preventDefault();
        e.returnValue = '';
    }
});

document.addEventListener('submit', async (e) => {
    const form = e.target;
    if (!form.matches('form[data-api]')) return;
    e.preventDefault();
    let warn = document.getElementById('apiWarn');
    if (!warn) {
        warn = document.createElement('div');
        warn.id = 'apiWarn';
        warn.style.cssText = 'display:none;background:#fef3c7;color:#92400e;border:1px solid #fcd34d;padding:9px 12px;border-radius:7px;font-size:.82rem;margin-bottom:12px;justify-content:space-between;align-items:center;';
        warn.innerHTML = '<span id="apiWarnText"></span><button type="button" onclick="this.parentElement.style.display=\'none\'" style="background:none;border:0;color:inherit;font-size:1.1rem;cursor:pointer;">&times;</button>';
        form.closest('.wrap, .card')?.parentElement?.insertBefore(warn, form.closest('.wrap, .card')?.parentElement?.firstChild) || form.prepend(warn);
    }
    warn.style.display = 'none';
    try {
        const res = await fetch(form.action, {
            method: (form.getAttribute('method') || 'POST').toUpperCase(),
            headers: { 'Accept': 'application/json' },
            body: new FormData(form)
        });
        const data = await res.json().catch(() => ({}));
        if (!res.ok) {
            const msg = data.message || (data.errors ? Object.values(data.errors).flat()[0] : 'Validation failed.');
            warn.querySelector('#apiWarnText').innerHTML = '<strong>Warning:</strong> ' + msg;
            warn.style.display = 'flex';
            window.scrollTo({ top: 0, behavior: 'smooth' });
            return;
        }
        isFormDirty = false;
        window.location.reload();
    } catch (err) {
        warn.querySelector('#apiWarnText').innerHTML = '<strong>Warning:</strong> Network error occurred.';
        warn.style.display = 'flex';
    }
});
</script>
