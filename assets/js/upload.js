document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('up-form');
    const videoInput = document.getElementById('video');
    const cancelBtn = document.querySelector('.studio-actions .btn-out');

    form?.addEventListener('submit', async function (e) {
        e.preventDefault();

        let ok = true;
        const title = document.getElementById('title').value.trim();
        const cat = document.getElementById('cat')?.value || '';
        const video = videoInput?.files[0];

        document.querySelectorAll('.f-err').forEach(el => el.textContent = '');

        if (title.length < 3) {
            document.getElementById('err-title').textContent = 'Минимум 3 символа';
            ok = false;
        }

        if (!cat) {
            const errCat = document.getElementById('err-cat');
            if (errCat) errCat.textContent = 'Выберите категорию';
            ok = false;
        }

        if (!video) {
            document.getElementById('err-video').textContent = 'Выберите файл';
            ok = false;
        } else if (video.type !== 'video/mp4') {
            document.getElementById('err-video').textContent = 'Только .mp4';
            ok = false;
        } else if (video.size > 100 * 1024 * 1024) {
            document.getElementById('err-video').textContent = 'Максимум 100 МБ';
            ok = false;
        }

        if (!ok) return;

        const btn = document.querySelector('.btn-studio');
        btn.disabled = true;
        btn.textContent = 'Загрузка...';

        const formData = new FormData(form);

        try {
            const res = await fetch('../api/upload.php', {
                method: 'POST',
                body: formData
            });
            const data = await res.json();
            console.log('Ответ сервера:', data);

            if (data.error) {
                alert(data.error);
                btn.disabled = false;
                btn.textContent = 'Сохранить';
                return;
            }

            if (data.ok) {
                alert('Видео загружено!');
                window.location.href = 'my-videos.php';
            }
        } catch (err) {
            console.error(err);
            alert('Ошибка сети');
            btn.disabled = false;
            btn.textContent = 'Сохранить';
        }
    });

    videoInput?.addEventListener('change', function () {
        const file = this.files[0];
        const container = document.getElementById('video-preview-container');
        const fileNameEl = document.getElementById('file-name');
        const videoLinkEl = document.getElementById('video-link');

        if (!file) {
            container.innerHTML = '<div class="preview-placeholder">Превью не выбрано</div>';
            if (fileNameEl) fileNameEl.textContent = 'не выбран';
            if (videoLinkEl) videoLinkEl.textContent = 'https://videola.ru/watch/...';
            return;
        }

        if (fileNameEl) fileNameEl.textContent = file.name;
        if (videoLinkEl) {
            const fakeId = Math.random().toString(36).substring(2, 10);
            videoLinkEl.textContent = `https://videola.ru/watch/${fakeId}`;
        }

        const url = URL.createObjectURL(file);
        container.innerHTML = `<video src="${url}" controls></video>`;
    });

    cancelBtn?.addEventListener('click', function () {
        if (confirm('Отменить изменения?')) {
            form.reset();
            document.getElementById('video-preview-container').innerHTML =
                '<div class="preview-placeholder">Превью не выбрано</div>';
            const fileNameEl = document.getElementById('file-name');
            const videoLinkEl = document.getElementById('video-link');
            if (fileNameEl) fileNameEl.textContent = 'не выбран';
            if (videoLinkEl) videoLinkEl.textContent = 'https://videola.ru/watch/...';
            document.querySelectorAll('.f-err').forEach(el => el.textContent = '');
        }
    });

    const commentItem = document.querySelector('.settings-item');
    if (commentItem) {
        let commentsOn = false;
        commentItem.style.cursor = 'pointer';
        commentItem.addEventListener('click', function () {
            commentsOn = !commentsOn;
            const status = this.querySelector('span[style*="color"]');
            if (status) {
                status.textContent = commentsOn ? 'Включены' : 'Выключены';
                status.style.color = commentsOn ? '#27ae60' : '#e74c3c';
            }
        });
    }
});