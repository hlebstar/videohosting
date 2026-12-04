document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.sidebar-link[data-tab]').forEach(link => {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            
            document.querySelectorAll('.sidebar-link').forEach(l => l.classList.remove('active'));
            this.classList.add('active');

            document.querySelectorAll('.tab-content').forEach(c => c.style.display = 'none');
            const tabId = this.dataset.tab;
            document.getElementById('tab-' + tabId).style.display = 'block';

            const titles = { videos: 'Видео', users: 'Пользователи', cats: 'Категории' };
            document.getElementById('admin-title').textContent = titles[tabId];
        });
    });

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

});