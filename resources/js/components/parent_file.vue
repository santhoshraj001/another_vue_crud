<template>
  <div id="small-container" >
  <h1>Welcome to this form {{ employeename }}</h1>
  <Employee-Forms @update-name="receiveName" @employee-updated="receiveEmployee" @update-employee="updateEmployee"
   @employee-details="receiveDetails" :editdetails="editdetails"/> <!-- this @employee-updated  this is custom emit event name from employee_form and receiveEmployee is method name -->
    <p id="message" v-if="message">{{message}}</p> 
    <!-- <div class="date-filter">
<label>Filter by Date:</label>

<input type="text" ref="calendar">
</div> -->
   <Employee-Table :employees="employees" :pagination="pagination" :perPage="perPage" @change-per-page="updatePerPage"
   @change-page="fetchEmployees" :search="search" @search-employee="updateSearch"
    @edit-employee="editEmployee" @delete-employee="deleteEmployee" @refresh-table="refreshTable"
    @sort="sortBy" :sortDirection="sortDirection" :selectedDates="selectedDates" 
    @selected-dates="updatedates"/>   <!-- this :employees="employees" this is attribute call in data function reactive datas (key:peoperty)  we can use in child component like a props-->
                                                <!-- : means v-bind
                                                      Parent passes its employees data
                                                     Child component receives it as a prop and displays it in a table -->
  </div>
</template>
<script>
import axios from 'axios';
import EmployeeTable from './std_table.vue'
import EmployeeForms from './std_form.vue'



export default {
  name: 'App',
  components: {
    EmployeeTable,
    EmployeeForms  // importing employee form component to app.vue and using in template tag
   
  },
  data() {
    return {
      employeename: '',   // its for live typing showing on head tag
      perPage: 5,
      employees: [],  // this is empty array and this is for receiving form data from child component and this is one way data flow from child to parent component
      pagination:{},
      currentpage: 1,
      lastpage: 1,
      search: "",
      editdetails: {},  // this is for receiving edit employee data from child component and this is one way data flow from child to parent component
      isEdit: false,
      selectedEmployee: null,
      message: "",
      sortField: 'id',
      sortDirection: 'asc',
      selectedDates: [],
    }
  },
  mounted() {
  this.fetchEmployees()
},

  methods: {
     receiveEmployee(data) {
    console.log("From Child:", data)
  },

receiveDetails(data) {
  console.log(data)
  this.fetchEmployees()
},
  receiveName(name) {
    this.employeename = name
  },
  fetchEmployees(page = 1) {
  axios.get(`/employees?page=${page}&per_page=${this.perPage}&search=${this.search}&sort_field=${this.sortField}
  &sort_direction=${this.sortDirection}&dates=${this.selectedDates}`)  // this is for pagination and this is send page number to controller and this is receive in controller like $request->page
    .then(response => {
      this.employees = response.data.data
      this.pagination = response.data
      this.currentpage = response.data.current_page
      this.lastpage = response.data.last_page

    })

    .catch(error => {
      console.error(error)
    })
},
updatePerPage(value) {
  this.perPage = value
  this.fetchEmployees(1)
},
updateSearch(value) {
  this.search = value
  this.fetchEmployees(1)
},
editEmployee(employee) {
  console.log('Edit employee:', employee)
  this.editdetails = {...employee}
  this.isEdit = true
  
  // You can perform actions here, such as opening an edit form or sending the employee data to another component

},
updatedates(dates){

this.selectedDates = dates
this.fetchEmployees(1)

},

updateEmployee(employee){

axios.put(`/employees/${employee.id}`, employee)
.then(()=>{
this.fetchEmployees(1)
})

},
deleteEmployee(id) {
  console.log('Delete employee with ID:', id)
  axios.delete(`/employees-del/${id}`)
    .then(() => {
      this.fetchEmployees(1)
      this.message = "Employee deleted successfully 👍"
    })
    .catch(error => {
      console.error('Error deleting employee:', error)
    })
  },

sortBy(field){

if(this.sortField === field){
  this.sortDirection = this.sortDirection === 'asc' ? 'desc' : 'asc'
  
  
  
}else{
  this.sortField = field
  this.sortDirection = 'asc'
}

this.fetchEmployees(1)

},
refreshTable() {
  this.sortDirection = 'asc'
  // this.sortField = 'id'
  this.fetchEmployees(1)
},
  }
}
</script>
<style>
#small-container {
  max-width: 1100px;
  margin: 40px auto;
  padding: 30px;
  background: #f8fafc;
  border-radius: 12px;
  box-shadow: 0 8px 25px rgba(0,0,0,0.08);
  font-family: Arial, Helvetica, sans-serif;
}

h1 {
  text-align: center;
  color: #1e293b;
  margin-bottom: 30px;
  font-weight: 600;
}
.per-page{
  font-weight: 600;
  border-radius: 18px;
  padding: 5px;
  max-width: fit-content;
background-color: #c2c5c4;
display:flex;
align-items:center;
gap:10px;
margin-bottom:10px;
}

.per-page select{
padding:6px 10px;
border-radius:20px;
border:1px solid #ccc;
}
select:focus{
  outline:none;
  border-color:#2563eb;
  box-shadow:0 0 5px rgba(37,99,235,0.3);
}
select{
  font-size: medium;
    font-weight: 600;
    border-style: solid;
    border-width: medium;
    border-color: darkgray;
}
/* .table-filter {
  margin-bottom: 10px;
}

.table-filter input {
  padding: 6px 10px;
  border: 1px solid #ccc;
  border-radius: 4px;
  width: 250px;
} */

</style>


 