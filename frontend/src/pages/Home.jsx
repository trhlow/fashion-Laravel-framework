import { useEffect, useState } from 'react';
import api from '../services/api';

export default function Home() {
    const [status, setStatus] = useState('Đang kiểm tra kết nối backend...');
    const [ok, setOk] = useState(null);

    useEffect(() => {
        api.get('/health')
            .then(() => {
                setOk(true);
                setStatus('Đã kết nối backend Laravel.');
            })
            .catch(() => {
                setOk(false);
                setStatus('Chưa kết nối được backend. Hãy chạy "php artisan serve" trong thư mục backend.');
            });
    }, []);

    return (
        <div className="container">
            <div className="p-5 mb-4 bg-body-tertiary rounded-3">
                <h1 className="display-5 fw-bold">Shop Online</h1>
                <p className="fs-5">Ứng dụng web bán hàng thời trang trực tuyến: Laravel + React + Bootstrap + MySQL.</p>
                <div className={`alert mb-0 ${ok === null ? 'alert-secondary' : ok ? 'alert-success' : 'alert-warning'}`}>
                    {status}
                </div>
            </div>
        </div>
    );
}
