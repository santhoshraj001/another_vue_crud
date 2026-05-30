<template>
    <div id="employee-table">
        <h1>Employee Table</h1> 
        <div style="margin-top: -10px; margin-bottom: 10px;">
          <button @click="$emit('refresh-table')" class="ref">Refresh</button>
        </div>

<div class="table-filter" style="display: flex;">
  <label style="margin-top: 2px; margin-right: 5px; font-family: cursive;">Search by filter 👉</label>
    <input type="text":value="search" @input="$emit('search-employee', $event.target.value)"  
    placeholder="Search employees...">

    <div class="date-filter" style="display: flex; margin-left: 35%; font-family: cursive;">
<label style="margin-top: 2px; margin-right: 5px;">Filter by Date :</label>
 <input type="text" ref="calendar" placeholder="Click to Calendar..." style="position: absolute; opacity: 0; border: none;">
 <span class="calendar-icon" @click="$refs.calendar.click()" style="margin-top: 2px;">📅</span>
    </div>

</div>
        <table>
            <thead>
                <tr>
                    <th>ID
                      <button class="sort" @click="$emit('sort','id')">{{ sortDirection === 'asc' ? '▲' : '▼' }}</button>
                    </th>
                    <th>Name
                      <button class="sort" @click="$emit('sort','name')">{{ sortDirection === 'asc' ? '▲' : '▼' }}</button>
                    </th>
                    <th>email
                      <button class="sort" @click="$emit('sort','email')">{{ sortDirection === 'asc' ? '▲' : '▼' }}</button>
                    </th>
                    <th>Office</th>
                    <th>Age
                      <button class="sort" @click="$emit('sort','age')">{{ sortDirection === 'asc' ? '▲' : '▼' }}</button>
                    </th>
                    <th>Salary</th>
                    <th>Total Mark</th>
                    <th>Add marks</th>
                    <th>Edit</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="employee in employees" :key="employee.id">
                    <td>{{ employee.id }}</td>
                    <td>{{ employee.name }}</td>
                    <td>{{ employee.email }}</td>
                    <td>{{ employee.office }}</td>
                    <td>{{ employee.age }}</td>
                    <td>{{ employee.salary }}</td>
                    <td>{{ employee.total ?? 'Not Added' }}</td>
                    <td><button @click="goMarks(employee.id)">Add</button></td>
                    <td><button @click="$emit('edit-employee', employee)">Edit</button></td>
                    <td><button @click="$emit('delete-employee', employee.id)">Delete</button></td>
                    
                </tr>
            </tbody>
            
        </table>
        <div class="pagination-info">
  Showing {{ pagination.from }} - {{ pagination.to }} of {{ pagination.total }}
        </div>
        <div class="select-pagebtn">
        
<div class="per-page">
<label>Items per page</label>
 <select :value="perPage" @change="$emit('change-per-page', $event.target.value)"> <!--$event =the browser event object,
                                                                                  target = the element that triggered the event, value = the selected option value -->
<option value="5">5</option>
<option value="15">15</option>
<option value="25">25</option>
<option value="50">50</option>
<option value="100">100</option>
</select>
</div>
          <div class="pagination">
          <button class="arrow" v-if="pagination.current_page > 1" 
          @click="$emit('change-page', pagination.current_page - 1)"> ← </button>
<button v-for="page in pagination.last_page" :key="page" @click="$emit('change-page', page)" :class="{ page: true, active: pagination.current_page === page }">{{ page }}</button>
       <button class="arrow" v-if="pagination.current_page < pagination.last_page"
        @click="$emit('change-page', pagination.current_page + 1)"> → </button>
        </div>
        </div>
    </div>
</template>
<script>
import flatpickr from "flatpickr"
import "flatpickr/dist/flatpickr.min.css"
export default {
    name: 'Employee-Table' ,  // this is component name use in app.vue inside template tag
    props: {
        employees: Array, // this data type is array and this is to receive data from parent component (app.vue)
        pagination: Object, // this is for receiving pagination data from parent component
        perPage: Number,   // this is for receiving per page data from parent component     
        search: String,    // this is for receiving search data from parent component
        sortDirection: String,    
        selectedDates: String,    
      },  

mounted(){
  flatpickr(this.$refs.calendar,{
mode:"multiple",
dateFormat:"Y-m-d",

onChange:(selectedDates,dateStr)=>{
this.$emit('selected-dates',dateStr)
}

})
},

    methods:{
   goMarks(id){
    console.log('clicked')
      this.$router.push({ name:'marks', params:{ id:id } })   // params = data passed through the URL path
   }
}
}

</script>
<style scoped>
#employee-table {
  background: white;
  padding: 25px;
  border-radius: 10px;
  box-shadow: 0 6px 18px rgba(0,0,0,0.08);
}

/* Title */
h1 {
  text-align: center;
  margin-bottom: 20px;
  color: #1e293b;
}

/* Table */
table {
  width: 100%;
  border-collapse: collapse;   /* IMPORTANT for single border */
  border: 1px solid #cbd5e1;   /* Outer border */
}

/* Table Header */
thead {
  background: #3e5b9c;
  color: white;
}

th {
  padding: 12px;
  text-align: center;          /* Center heading */
  font-weight: 600;
  border: 1px solid #cbd5e1;   /* Column lines */
}

/* Table Data */
td {
  padding: 12px;
  text-align: center;          /* Center values */
  border: 1px solid #cbd5e1;   /* Row + Column lines */
}

/* Hover Effect */
tbody tr:hover {
  background: #f8fafc;
}

/* Zebra Rows (Optional Professional Look) */
tbody tr:nth-child(even) {
  background: #f9fafb;
}
.select-pagebtn {
  border-radius: 15px;
  background-color: #eceef2;
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
}

/* per page section */
.per-page {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-top: 10px;
  margin-left: 10px;
}

/* pagination container */
.pagination {
  display: flex;
  align-items: center;
  justify-content: center;
  flex: 1;
  flex-wrap: wrap;
  margin-right: 19%;
}

/* page buttons */
.page {
  background: transparent;
  border: none;
  font-size: 18px;
  font-weight: 600;
  color: #94a3b8;
  margin: 0 8px;
  cursor: pointer;
  padding: 8px 12px;
}

.page.active {
  border: 2px solid #0f0f0f;
  background: white;
  color: #475569;
}

/* arrows */
.arrow {
  background: transparent;
  border: none;
  font-size: 18px;
  margin: 0 10px;
  cursor: pointer;
}
.pagination-info {
  display: flex;
  justify-content: center;
  align-items: center;
  margin: 12px 0;
  font-size: 14px;
  color: #6b7280;
  font-weight: 500;
  letter-spacing: 0.5px;
}

/* .arrow:disabled {
  opacity: 0.4;
  cursor: not-allowed;
} */

input{
    height: 25px;
    width: 187px;
    border-style: solid;
    border-radius: 5px;
    margin-bottom: 10px;
    font-size: unset;
    font-family: cursive;
}
.sort {
    -WEBKIT-TEXT-STROKE-WIDTH: THICK;
    border: none;
    background-color: #3e5b9c;
    cursor: pointer;
}
.ref{
  width: 78px;
    height: 30px;
    border-style: solid;
    border-radius: 8px;
    background: cornflowerblue;
    font-size: medium;
    font-family: cursive;
}
</style>
   