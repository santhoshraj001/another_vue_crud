import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
axios.defaults.baseURL =
    window.location.origin.includes('8000')
        ? 'http://127.0.0.1:8000'
        : 'http://localhost/another_vue_crud/public'