document.querySelectorAll('.status-select').forEach(select => {
    select.addEventListener('change', async (e) => {
        const id = e.target.dataset.id;
        const status = e.target.value;

        const response = await fetch('/api/tickets.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id, status })
        });

        const data = await response.json();
        if (data.success) {
            const toast = document.getElementById('toast');
            toast.textContent = data.message;
            toast.style.display = 'block';
            setTimeout(() => toast.style.display = 'none', 2500);
        }
    });
});
document.querySelectorAll('.delete-btn').forEach(btn => {
    btn.addEventListener('click', async (e) => {
        const id = e.target.dataset.id;
        if (!confirm('Czy na pewno chcesz usunąć to zgłoszenie?')) return;

        const response = await fetch(`/api/tickets.php?id=${id}`, {
            method: 'DELETE'
        });

        const data = await response.json();
        if (data.success) {
            e.target.closest('.ticket-card').remove();
            const toast = document.getElementById('toast');
            toast.textContent = data.message;
            toast.style.display = 'block';
            setTimeout(() => toast.style.display = 'none', 2500);
        }
    });
});