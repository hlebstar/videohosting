import http from 'k6/http';
import { check, sleep } from 'k6';

export const options = {
    stages: [
        { duration: '10s', target: 10 }, 
        { duration: '30s', target: 10 },
        { duration: '10s', target: 0 },  
    ],
    thresholds: {
       http_req_duration: ['p(95)<1000'], 
        http_req_failed: ['rate<0.01'],  
    },
};

export default function () {
    const resVideos = http.get('http://127.0.0.1:8001/api/v1/videos');
    
    check(resVideos, {
        'Получение видео: статус 200': (r) => r.status === 200,
    });

    const resComments = http.get('http://127.0.0.1:8001/api/v1/comments/1'); 
    check(resComments, {
        'Получение комментов: статус 200': (r) => r.status === 200,
    });

    sleep(1); 
}