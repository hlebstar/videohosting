document.addEventListener('DOMContentLoaded', () => {
    const menuBtn = document.getElementById('user-menu-btn');
    const dropdown = document.getElementById('user-dropdown');

    if (menuBtn && dropdown) {
        menuBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            dropdown.classList.toggle('show');
        });
        document.addEventListener('click', (e) => {
            if (!dropdown.contains(e.target) && e.target !== menuBtn) {
                dropdown.classList.remove('show');
            }
        });
    }

    const searchInput = document.getElementById('video-search');
    const tableBody = document.getElementById('video-table-body');

    if (searchInput && tableBody) {
        searchInput.addEventListener('input', function () {
            const query = this.value.toLowerCase().trim();
            const rows = tableBody.querySelectorAll('tr');

            rows.forEach(row => {
                const titleElement = row.querySelector('.table-vid-title');
                if (!titleElement) return;

                const text = titleElement.textContent.toLowerCase();

                if (text.includes(query)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }

    const avatarInput = document.getElementById('avatar-input');
    const btnEditAvatar = document.getElementById('btn-edit-avatar');
    const avatarPreview = document.getElementById('avatar-preview');

    if (btnEditAvatar && avatarInput && avatarPreview) {
        btnEditAvatar.addEventListener('click', () => {
            avatarInput.click();
        });

        avatarInput.addEventListener('change', async function () {
            const file = this.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function (e) {
                avatarPreview.innerHTML = `<img src="${e.target.result}" alt="Аватар">`;
            };
            reader.readAsDataURL(file);

            const formData = new FormData();
            formData.append('avatar', file);

            try {
                const res = await fetch('../functions/upload_avatar.php', {
                    method: 'POST',
                    body: formData
                });
                const data = await res.json();

                if (!data.ok) {
                    alert('Ошибка: ' + data.error);
                }
            } catch (e) {
                console.error(e);
                alert('Ошибка сети при загрузке');
            }
        });
    }
});