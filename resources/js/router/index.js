import { createRouter, createWebHistory } from 'vue-router'
import Employee from '../components/parent_file.vue'
import Marks from '../components/std_markform.vue'

const routes = [
    {
        path: '/student_log',
        name: 'employee',
        component: Employee
    },
    // {
    //     path: '/std-marks',   // ✅ MUST MATCH
    //     name: 'marks',
    //     component: Marks
    // },
    {
   path:'/std-marks/:id',
   name:'marks',
   component:Marks
}
]

export default createRouter({
    history: createWebHistory('/another_vue_crud/public/','/'),
    routes
})