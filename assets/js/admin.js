document.querySelectorAll('.btn-save').forEach(btn => {
    btn.addEventListener('click', async function () {
        const row = this.closest('tr');
        const select = row.querySelector('.status-sel');
        const id = select.dataset.id;
        const status = select.value;

        try {
            const res = await fetch('../api/admin_status.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ video_id: id, status: status })
            });
            const data = await res.json();

            if (data.ok) {
                alert('Статус успешно обновлен!');
            } else {
                alert('Ошибка: ' + data.error);
            }
        } catch (e) {
            alert('Ошибка сети');
        }
    });
});