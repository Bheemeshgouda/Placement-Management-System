<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Add Company</title>
    <link rel="stylesheet" type="text/css" href="css/addcomp.css">
    <?php include_once 'includes/header.php' ?>
    <style>
        /* Add basic reset */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* Body styling */
body {
    font-family: Arial, sans-serif;
    background-color: #f5f5f5;
    color: #333;
    margin: 0;
    padding: 0;
}

/* Header and page title styling */
h1 {
    font-size: 30px;
    font-weight: bold;
    color: #4B83EA;
    text-align: center;
    margin-bottom: 20px;
}

/* Form styling */
.form-row {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    margin-bottom: 20px;
}

.form-group {
    width: 48%;
    margin-bottom: 20px;
}

label {
    font-weight: bold;
    color: #555;
    font-size: 14px;
    margin-bottom: 5px;
    display: block;
}

/* Form input fields styling */
input[type="text"], input[type="number"], input[type="date"], textarea, select {
    width: 100%;
    padding: 12px 15px;
    font-size: 14px;
    border: 1px solid #ddd;
    border-radius: 5px;
    margin-top: 5px;
    box-shadow: inset 0 1px 3px rgba(0,0,0,0.1);
    background-color: #fff;
}

/* Input focus effect */
input[type="text"]:focus, input[type="number"]:focus, input[type="date"]:focus, textarea:focus, select:focus {
    border-color: #4B83EA;
    outline: none;
    box-shadow: 0 0 5px rgba(75, 131, 234, 0.5);
}

/* Button styling */
button[type="submit"] {
    width: 250px;
    padding: 12px;
    background: linear-gradient(to left, #4B83EA, #504EC2);
    color: white;
    font-weight: bold;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
    margin-top: 20px;
    transition: background 0.3s ease;
}

button[type="submit"]:hover {
    background: linear-gradient(to left, #4B83EA, #3A58B9);
}

/* Image styling */
#img1 {
    max-width: 100%;
    height: auto;
    margin-bottom: 30px;
}

#img2 {
    max-width: 100%;
    height: auto;
}

/* Content box styling */
.content {
    background-color: white;
    padding: 40px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    margin: 20px;
    margin-top: -1000px;
}

/* Responsive design */
@media (max-width: 768px) {
    .form-group {
        width: 100%;
    }
}

@media (max-width: 480px) {
    h1 {
        font-size: 24px;
    }

    button[type="submit"] {
        width: 100%;
    }
}

    </style>
</head>
<body>
    <div>
    	<!-- <img id="img2" src="../images/walk.png" width="550px" style="position: absolute; position: fixed; z-index: 1; margin-left: 60%; margin-top: 50vh;">
    </div>
    <img src="../images/add.png" id="img1"> -->
    
    <div class="content" style="margin-top: 40px; margin-left: 20px;">
    	<h1 class="form-row justify-content-center" style="margin-left: 100px;">Add Company</h1> <br>
    	<form action="addcomp.inc.php" autocomplete="off" method="POST">
			<input type="text" style="display: none;" autocomplete="false">
		    <div class="row justify-content-center align-items-baseline">
		      <div class="center one">
		        <div class="form-row">
		        	<div class="form-group col-md-6">
			          <label for="cid">Company ID</label>
			          <input type="text" class="form-control" id="cid" name="cid" placeholder="Company ID" disabled>
			        </div>
			        <div class="form-group col-md-6">
			          <label for="cname">Company Name</label>
			          <input type="text" class="form-control" id="cname" name="cname" placeholder="Company Name" required>
			        </div>
		        </div>

		        <!-- Adding Role, Package, Min CGPA, and Last Date fields -->
		        <div class="form-row">
		        	<div class="form-group col-md-6">
			          <label for="role">Role</label>
			          <input type="text" class="form-control" id="role" name="role" placeholder="Role" required>
			        </div>
			        <div class="form-group col-md-6">
			          <label for="package">Package</label>
			          <input type="number" class="form-control" id="package" name="package" placeholder="Package" step="0.01" required>
			        </div>
		        </div>
		        <div class="form-row">
		        	<div class="form-group col-md-6">
			          <label for="min_cgpa">Min CGPA</label>
			          <input type="number" class="form-control" id="min_cgpa" name="min_cgpa" placeholder="Min CGPA" step="0.01" required>
			        </div>
			        <div class="form-group col-md-6">
			          <label for="last_date">Last Date</label>
			          <input type="date" class="form-control" id="last_date" name="last_date" required>
			        </div>
		        </div>

		        <!-- Adding Website, Industry Type, Status, Telephone, and Address fields -->
		        <div class="form-row">
		        	<div class="form-group col-md-6">
			          <label for="website">Website</label>
			          <input type="text" class="form-control" id="website" name="website" placeholder="Website" required>
			        </div>
			        <div class="form-group col-md-6">
			          <label for="ctype">Industry Type</label>
			          <select class="custom-select" name="ctype" required>
			          	<option value="IT">IT</option>
			          	<option value="BPO">BPO</option>
			          </select>
			        </div>
		        </div>
		        <div class="form-row">
			        <div class="form-group col-md-6">
			          <label for="status">Status</label>
			          <select class="custom-select" name="status" required>
			          	<option value="Active">Active</option>
			          	<option value="Inactive">Inactive</option>
			          </select>
			        </div>
		        	<div class="form-group col-md-6">
			          <label for="telephone">Phone</label>
			          <input type="tel" pattern="^\d{10}$" class="form-control" id="telephone" name="telephone" placeholder="Phone" required>
			        </div>
		        </div>
		        <div class="form-group">
		          <label for="address">Address</label>
		          <textarea class="form-control" id="address" name="address" placeholder="Address" required></textarea>
		        </div>
		        <div class="form-row justify-content-center">
		        	<button type="submit" class="btn" name="add" style="width: 250px; color: white; font-weight: bold; background: linear-gradient(to left, #4B83EA, #504EC2);">Add Company</button>
		        </div>
		      </div>
		    </div>
		  </form> 
    </div>
    
    <?php include_once 'includes/footer.php' ?>
	
	<script>
		// Phone number validation to ensure it's exactly 10 digits
		var a = document.getElementById("telephone").value;
		function f() {
			if (a.length > 10) {
				alert("Numbers must be equal to 10 digits");
			}	
		}
	</script>
</body>
</html>
