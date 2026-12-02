import { Link } from 'react-router-dom';

export default function NotFound() {
    return (
        <div className="container text-center py-5">
            <h1 className="display-4">404</h1>
            <p>Không tìm thấy trang bạn yêu cầu.</p>
            <Link to="/" className="btn btn-dark">Về trang chủ</Link>
        </div>
    );
}
