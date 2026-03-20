<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="css/bootstrap.min.css" />
  <title>register</title>
  <style>
      body {
    font-family: Arial;
    margin: 0;
    background: #f4f4f4;
}

h1 {
    background: #003366;
    color: white;
    text-align: center;
    padding: 15px;
}

.form-container {
    background: white;
    width: 40%;
    margin: 40px auto;
    padding: 20px;
    border-radius: 10px;
}

form {
    display: flex;
    flex-direction: column;
}

input, select, textarea {
    margin: 10px 0;
    padding: 10px;
}

button {
    padding: 10px;
    background: green;
    color: white;
    border: none;
    cursor: pointer;
}

button:hover {
    background: darkgreen;
}
  </style>
</head>

<body>
  <h1 style="text-align: center; font-style: oblique; color: rosybrown;"> Government Job Application Form </h1>
<div class="container border border-dark border-3 text-center mt-10 mb-10 p-3" >
<section class="form-container">

    <form action="#" method="post">
        <table>
            <tr>
                <td>Name </td>
                <td><input type="text" name="fullname" placeholder="Full Name" required></td>
            </tr>   
        </table>
        <table>
            <tr>
                <td>Date Of Birth </td>
                <td><input type="date" name="dob" required></td>
            </tr>
        </table>
        
        <select name="gender">
            <option value="">Select Gender</option>
            <option>Male</option>
            <option>Female</option>
            <option>Other</option>
        </select>
        <table>
            <tr>
                <td>Email </td>
                <td><input type="email" name="email" placeholder="Email" required></td>
            </tr>
        </table><br>
        <table>
            <tr>
                <td>Phone Number </td>
                <td><input type="tel" name="phone" placeholder="Phone Number" required></td>
            </tr>
        </table>
        <br>
        <table>
            <tr>
                <td>Qualification </td>
                <td><input type="text" name="qualification" placeholder="Qualification" required></td>
            </tr>
        </table>
        <br>
        <table>
            <tr>
                <td>Select job </td>
                <td><select name="job">
            <option value="">Select Job</option>
            <option>Clerk</option>
            <option>Police Constable</option>
            <option>Teacher</option>
            <option>Lab Technician</option>
            <option>Postman</option>
            <option>Railway Clerk</option>
            <option>Forest Guard</option><br> 
        </select></td>
            </tr>
        </table>
        <table>
            <tr>
                <td>Address </td>
                <td><textarea name="address" placeholder="Address"></textarea></td>
            </tr>
        </table>
        <input type="file" name="resume">

        <button type="submit" class="btn btn-primary p-3" style="margin-top: 15px; color: white; background: green; padding: 10px;">Submit Application</button>
        </table>
    </form>

</section>
</div>
</body>
</html>