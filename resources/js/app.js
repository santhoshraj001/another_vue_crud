import './bootstrap';

import './bootstrap'
import { createApp } from 'vue'
import App from './components/App.vue'
import parentfile from './components/parent_file.vue'
import router from './router'

createApp(App).use(router).mount('#app')


