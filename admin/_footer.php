    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<script>
document.addEventListener('click', async (event) => {
    const button = event.target.closest('.copy-report-link');
    if (!button) return;

    const publicUrl = new URL(button.dataset.reportPath, window.location.href).href;
    try {
        await navigator.clipboard.writeText(publicUrl);
    } catch (error) {
        const field = document.createElement('textarea');
        field.value = publicUrl;
        field.setAttribute('readonly', '');
        field.style.position = 'fixed';
        field.style.opacity = '0';
        document.body.appendChild(field);
        field.select();
        document.execCommand('copy');
        field.remove();
    }

    const originalText = button.textContent;
    button.textContent = 'Copied!';
    button.classList.add('btn-success');
    button.classList.remove('btn-outline-dark');
    window.setTimeout(() => {
        button.textContent = originalText;
        button.classList.remove('btn-success');
        button.classList.add('btn-outline-dark');
    }, 1800);
});
</script>
</body>
</html>
