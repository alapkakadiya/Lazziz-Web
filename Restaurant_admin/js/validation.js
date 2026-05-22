
//Restaurant Name Validation
function isFname(evt) 
		{
 		   evt = (evt) ? evt : window.event;
  			var charCode = (evt.which) ? evt.which : evt.keyCode;
			var tel = document.getElementById('example-text-input-1');
  			if (charCode > 32 && (charCode < 65 || charCode > 90) && (charCode < 97 || charCode > 122) ) 
			{
    				return false;
 			}
  			else
		        {
				if (tel.value.length < 50)
				{
					return true;
				}
				else
				{
					//alert("Please enter only Alphabets Numbers.");
					return false;
				}
			}
		}

//Email validation

		function ValidateEmail() 
		{
		 var email = document.getElementById("exampleInputEmail1").value;
		 var lblError = document.getElementById("lblError");
		 lblError.innerHTML = "";
		 var expr = /^([\w-\.]+)@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.)|(([\w-]+\.)+))([a-zA-Z]{2,4}|[0-9]{1,3})(\]?)$/;	
		 if (!expr.test(email)) 
		{
			   lblError.innerHTML = "Invalid email address.";
		}
	 }

    // Phone Number validation
	 function isNumber(evt) 
		{
 			evt = (evt) ? evt : window.event;
  			var charCode = (evt.which) ? evt.which : evt.keyCode;
			var tel = document.getElementById('example-tel-input-3');
  			if (charCode > 31 && (charCode < 48 || charCode > 57)) 
			{
    				return false;
 			}
  			else
		    {
				if (tel.value.length < 10)
				{
					return true;
				}
				 else 
				{
					
					//alert("Please enter only 10 Numbers.");
					return false;
					
				} 
			}
		}

		// Lincense Number Validation

		function isLincense(evt) 
		{
 			evt = (evt) ? evt : window.event;
  			var charCode = (evt.which) ? evt.which : evt.keyCode;
			var tel = document.getElementById('example-lincense-input-3');
  			if (charCode > 31 && (charCode < 48 || charCode > 57)) 
			{
    				return false;
 			}
  			else
		    {
				if (tel.value.length < 14)
				{
					return true;
				}
				 else 
				{
					
					//alert("Please enter only 10 Numbers.");
					return false;
					
				} 
			}
		}

		//Pincode Validation
		function isPin(evt) 
		{
 		        evt = (evt) ? evt : window.event;
  			var charCode = (evt.which) ? evt.which : evt.keyCode;
			var tel = document.getElementById('example-pin-input-3');
  			if (charCode > 31 && (charCode < 48 || charCode > 57)) 
			{
    				return false;
 			}
  			else
		        {
				if (tel.value.length < 6)
				{
					return true;
				}
				else
				{
					//alert("Please enter only 6 Numbers.");
					return false;
				}
			}
		}