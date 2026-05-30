<template>
    <div id="employee-marks">
        <h3>ENTER YOUR MARKS</h3>
        <form @submit.prevent="savemark">
            <label for="mark">Tamil :
                <input type="text" v-model="marks.tamil" placeholder="enter your tamil mark">
            </label>
            <p class="one">{{ error.tamil }}</p>
             <label for="mark">English :
                <input type="text" v-model="marks.english" placeholder="enter your english mark">
            </label>
            <p class="one">{{ error.english }}</p>
             <label for="mark">Chemistry :
                <input type="text" v-model="marks.chemistry" placeholder="enter your chemistry mark">
            </label>
            <p class="one">{{ error.chemistry }}</p>
<button type="submit">Submit Marks</button>
        </form>
        
    </div>
</template>

<script>
import axios from 'axios';
export default {
    name: 'Employee-Marks',
    data(){
        return {
            marks: {
                employee_id: null,
                tamil: "",
                english: "",
                chemistry: "",
             },
             error: {
                tamil: null,
                english: null,
                chemistry: null,
             },
                
    }
    },

    mounted(){
 this.marks.employee_id = this.$route.params.id
 },

methods:{   
savemark(){
    this.validatemark()
    if(this.error.tamil || this.error.english || this.error.chemistry){
        return
    }
    console.log("DATA SENDING:", this.marks)
    axios.post('/std-marks',this.marks)        // axios.post('/std-marks/'+this.marks.employee_id,this.marks)
    .then(res=>{
        alert('Total Mark : '+res.data.total_mark)
        this.$router.push('/student_log')           // i think this line used to return back path after submit the form
    })
    .catch(err=>{
    console.log(err.response.data)
    })

    },
    validatemark(){
        this.error.tamil = this.marks.tamil ? null : "Tamil mark is required"
        this.error.english = this.marks.english ? null : "English mark is required"
        this.error.chemistry = this.marks.chemistry ? null : "Chemistry mark is required"
    },
    
},

}

</script>
        <style scoped>
        .one{
            color: red;
            font-size: small;
            margin-top: 2px;
        }
/* Main Container */
#employee-marks {
    
    max-width: 450px;
    margin: 60px auto;
    padding: 30px;
    background: #f8fafc;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    font-family: Arial, Helvetica, sans-serif;
}

/* Heading */
h3 {
    text-align: center;
    margin-bottom: 25px;
    color: #1e293b;
    font-weight: 600;
}

/* Form Layout */
form {
    display: flex;
    flex-direction: column;
}

/* Label */
label {
    display: flex;
    flex-direction: column;
    margin-bottom: 15px;
    font-weight: 600;
    color: #334155;
}

/* Input Fields */
input {
    margin-top: 6px;
    padding: 10px;
    border-radius: 6px;
    border: 1px solid #cbd5e1;
    outline: none;
    transition: 0.3s;
    font-size: 14px;
}

/* Input Focus Effect */
input:focus {
    border-color: #2563eb;
    box-shadow: 0 0 6px rgba(37,99,235,0.3);
}

/* Submit Button */
button {
    margin-top: 20px;
    padding: 12px;
    background: linear-gradient(135deg,#2563eb,#1d4ed8);
    color: white;
    border: none;
    border-radius: 6px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

/* Hover Effect */
button:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}
</style>