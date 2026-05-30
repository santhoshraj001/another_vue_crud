<template>
 
  <div class="one">
     <form @submit.prevent="saveuser">   <!--v-on:submit.prevent="handlesubmit"   .prevent stop the page reload -->
    <label for="name">Name: </label>
    <input type="text" id="name" v-model="employee.name">
    <p style="color: red">{{ errors.name }}</p>
    <label for="email">Email:</label>
    <input type="email" id="email" v-model="employee.email">
    <p style="color: red">{{ errors.email }}</p>
    <label for="office">Office:</label>
    <input type="text" id="office" v-model="employee.office">
    <p style="color: red">{{ errors.office }}</p>
    <label for="age">Age:</label>
    <input type="number" id="age" v-model="employee.age">
    <p style="color: red">{{ errors.age }}</p>
    <label for="salary">Salary:</label>
    <input type="number" id="salary" v-model="employee.salary">
    <p style="color: red">{{ errors.salary }}</p>
    <button type="submit" v-if="!isEdit">Add Employee</button>
    <button type="button" v-else @click="updateEmployee">update</button>
    <button type="button" v-if="isEdit" @click="cancelEdit">Cancel</button>
    </form>
    <p id="message" v-if="message">
      {{message}}</p>
  </div>
</template>
<script>
import axios from 'axios';

export default {
  name: 'Employee-Forms',
  props: {
    editdetails: Object,  
  },
  data() {
    return {
                                                       
        errors: {
         name: null,
         email: null,
         office: null,
         age: null,
         salary: null,
        },
      // form data can be added here
      employee: {
        id: null,
        name: '',   // this is name property for receiving form data and this is reactive data , call in input field like(v-model="employee.name") and this is one property for receiving form data and all fields name is call like a property
        email: '',
        office: '',
        age: null,
        salary: null,
      
      },
      message: "",
      isEdit: false,
    }
  },
  watch: {
    employee: {
      handler(newValue) {
        // send updated employee to parent
      this.$emit('employee-updated', newValue)   //employee-updated is custom event name and newValue is form data and this is send to parent component like app.vue and this is one way data flow from child to parent component
      },
        deep: true
    },
    'employee.name'(newValue) {
    this.$emit('update-name', newValue)
  },
   editdetails(newValue) {
    if (newValue) {
      this.employee = { ...newValue }
      this.isEdit = true
    }
  },

  },

  methods:{
    saveuser() {

  this.validateForm()

  if (!this.invalidform) {
    return
  }

  axios.post('/employees-in', this.employee)
    .then(response => {

      // send data to parent AFTER DB save
      this.$emit('employee-details', response.data)
      this.message = response.data.message

      this.resetForm()

    })
    .catch(error => {
      console.log(error.response.data)
    })
},
updateEmployee() {
  this.$emit('update-employee', this.employee)
  this.message = "Employee updated successfully 👍"
  this.resetForm()

this.isEdit = false
},


    resetForm() {
    this.employee = {
      id: null,
      name: '',
      email: '',
      office: '',
      age: null,
      salary: null,
      
    }

    this.errors = {}
  },

    validateForm() {

    this.errors = {}

    if (!this.employee.name) {
      this.errors.name = "Name is required"
    }

    if (!this.employee.email) {
      this.errors.email = "Email is required"
    }

    if (!this.employee.office) {
      this.errors.office = "Office is required"
    }

    if (!this.employee.age) {
      this.errors.age = "Age is required"
    }

    if (!this.employee.salary) {
      this.errors.salary = "Salary is required"
    }
    

  },
cancelEdit() {
  this.isEdit = false
  this.resetForm()
  this.$route.push({ name: 'employee' })  // this will navigate to the route named 'employee' in index.js after canceling the edit
},

    
  },
computed: {
  invalidform() {
    return Object.keys(this.errors).length === 0
  }
}
}
</script>

<style scoped>
.one {
  background: white;
  padding: 25px;
  border-radius: 10px;
  box-shadow: 0 6px 18px rgba(0,0,0,0.08);
  max-width: 400px;
  margin: 0 auto 30px auto;
}

form {
  display: flex;
  flex-direction: column;
}

label {
  font-weight: 600;
  margin-top: 12px;
  color: #334155;
}

input {
  padding: 10px;
  margin-top: 6px;
  border-radius: 6px;
  border: 1px solid #cbd5e1;
  outline: none;
  transition: 0.3s;
}

input:focus {
  border-color: #2563eb;
  box-shadow: 0 0 5px rgba(37,99,235,0.3);
}

p {
  font-size: 13px;
  margin: 3px 0;
}

button {
  margin-top: 20px;
  padding: 12px;
  background: linear-gradient(135deg,#3e5b9c,#3e5b9c);
  color: white;
  border: none;
  border-radius: 6px;
  font-weight: bold;
  cursor: pointer;
  transition: 0.3s;
}

button:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}
#message{
  display: flex;
   justify-content: center; 
   margin-top: 8px;
   font-style: italic;
   font-size: unset;
}
</style>