document.addEventListener('DOMContentLoaded', () => {
    const videoId = document.getElementById('video-id')?.value;
    
    // Берем ID пользователя из скрытого поля, которое вывел PHP
    const userId = document.getElementById('user-id')?.value;

    async function sendVote(type) {
        if (!videoId) return;
        if (!userId) {
            alert('Войдите в аккаунт, чтобы ставить лайки');
            return;
        }

        try {
            const res = await fetch('http://127.0.0.1:8001/api/v1/like', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ video_id: parseInt(videoId), user_id: parseInt(userId), type: type })
            });
            const data = await res.json();

            if (data.error || data.detail) {
                alert(data.error || data.detail);
                return;
            }

            if (data.ok) {
                document.getElementById('likes').textContent = data.likes;
                document.getElementById('dislikes').textContent = data.dislikes;
            }
        } catch (e) {
            console.error(e);
            alert('Ошибка сети. Запущен ли Python-сервер?');
        }
    }

    document.getElementById('btn-like')?.addEventListener('click', () => sendVote('like'));
    document.getElementById('btn-dislike')?.addEventListener('click', () => sendVote('dislike'));

    //коменты
    document.getElementById('com-form')?.addEventListener('submit', async function (e) {
        e.preventDefault();

        const input = document.getElementById('com-text');
        const err = document.getElementById('err-com');
        const text = input.value.trim();

        if (err) err.textContent = '';

        if (!userId) {
            if (err) err.textContent = 'Войдите, чтобы комментировать';
            return;
        }

        if (text.length < 2) {
            if (err) err.textContent = 'Минимум 2 символа';
            return;
        }

        try {
            const res = await fetch('http://127.0.0.1:8001/api/v1/comments', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ 
                    video_id: parseInt(videoId), 
                    text: text,
                    user_id: parseInt(userId) 
                })
            });
            const data = await res.json();

            if (data.detail || data.error) {
                if (err) err.textContent = data.detail || data.error;
                return;
            }

            if (data.ok) {
                const list = document.getElementById('com-list');
                const msg = document.createElement('div');
                msg.className = 'chat-msg';

                const user = document.createElement('span');
                user.className = 'chat-user';
                user.textContent = data.comment.login;

                const txt = document.createElement('span');
                txt.className = 'chat-text';
                txt.textContent = ' ' + data.comment.text;

                msg.appendChild(user);
                msg.appendChild(txt);
                list.appendChild(msg);
                list.scrollTop = list.scrollHeight;
                
                input.value = '';
            }
        } catch (e) {
            console.error(e);
            if (err) err.textContent = 'Ошибка сети. Запущен ли Python-сервер?';
        }
    });
});