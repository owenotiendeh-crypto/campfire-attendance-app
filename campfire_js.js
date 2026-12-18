//declare  Campfire.html input IDs as variables
let field1 = "first_name"   
let field2 = "last_name"
let field3 = "gender"
let field4 = "age_group"
let field5 = "phone_number"
  
  

    // find <form> in campfire.html, declare it as variable "form"
let form = document.querySelector("form");
 
form.addEventListener("submit", function (event) {
      //access the id's from Campfire.html -document.getElementById
          // .value reads the user input as written exactly
             // .trim() cleans the written user input(removes spaces at its front and back)
let firstName = document.getElementById(field1).value.trim();
let lastName = document.getElementById(field2).value.trim();
let gender = document.getElementById(field3).value.trim(); 
let ageGroup = document.getElementById(field4).value.trim();
let phoneNumber = document.getElementById(field5).value.trim();

  
  // Check that every single field has a value
        if (
            firstName === "" ||
            lastName === "" ||
            gender === "" ||
            ageGroup === "" ||
            phoneNumber === ""
            ) {
      event.preventDefault(); // Stop form from submitting
      alert("Please fill in all fields before submitting."); // alert is an output code for js
      return;
  }

  // Confirm when all fields are completed
  alert("Form submitted successfully!");
});