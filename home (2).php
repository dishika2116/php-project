
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="css/bootstrap.min.css" />
  <title>home</title>
  <style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: Arial;
}

body{
    background:#f4f4f4;
}

/* Navbar */
nav{
    background:#0d47a1;
    padding:15px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}
nav h1{
    color:white;
}

nav ul{
    display:flex;
    list-style:none;
}

nav ul li{
    margin:0 15px;
}

nav ul li a{
    color:white;
    text-decoration:none;
}

/* Header */
.header{
    background:#1976d2;
    color:white;
    text-align:center;
    padding:40px;
}

/* Job Section */
.jobs{
    padding:30px;
}

.jobs h2{
    text-align:center;
    margin-bottom:20px;
}

/* Table */
table{
    width:100%;
    border-collapse:collapse;
    background:white;
}

table th, table td{
    padding:15px;
    border:1px solid #ccc;
    text-align:center;
}
table th{
    background:#0d47a1;
    color:white;
}

footer{
    background:#0d47a1;
    color:white;
    text-align:center;
    padding:15px;
    margin-top:20px;
}
.about{
    padding:30px;
    background:white;
    margin:20px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
    text-align:center;
}

.about h2{
    margin-bottom:15px;
    color:#0d47a1;
}

.about p{
    font-size:16px;
    color:#333;
    line-height:1.6;
}
</style>

</head>

<body>
  <div class="header">
    <h2>Latest Government Jobs</h2>
    <p>Check eligiblity and apply before the lastv date</p>
  </div>
  <section class="about">
    <h2>About the Portal</h2>
    <p>The Govt Job Portal is an online platform designed ton provide the latest updates on government job opportunities across India. 
        This portal helps candidates easily find suitable jobs based on their qualifications and interests. 
        Users can check job details, eligibility criteria, important dates, and apply directly through a simple registration process.
    </p>
  </section>
  <section class="about">
    <h2>About Government Jobs</h2>
    <p>
        Government jobs are one of the most secure and respected career options. 
        They offer benefits such as job stability, good salary, pensions, and career growth. 
        Various sectors like Railways, Banking, SSC, Defence, and Police regularly release vacancies for eligible candidates.
    </p>
</section>
  <section class="jobs">
    <h2>Available Jobs</h2>
    <table>
      <tr>
        <th>Job Types</th>
        <th>Eligiblity</th>
        <th>Last Date</th>
      </tr>
      <tr>
        <tr>Clerk</tr>
        <tr>10th Pass</tr>
        <tr>30 April 2026</tr>
      </tr>
      <tr>
        <tr>Police Constable</tr>
        <tr>12th Pass</tr>
        <tr>15 May 2026</tr>
      </tr>
      <tr>
        <tr>Teacher</tr>
        <tr>Graduate</tr>
        <tr>30 March 2026</tr>
      </tr>
      <tr>
        <tr>Lab Technician</tr>
        <tr>12th Pass</tr>
        <tr>10 June 2026</tr>
      </tr>
      <tr>
        <tr>Postman</tr>
        <tr>10th Pass</tr>
        <tr>25 April 2026</tr>
      </tr>
      <tr>
        <tr>Railway Clerk</tr>
        <tr>12th Pass</tr>
        <tr>10 July 2026</tr>
      </tr>
    </table>
  </section>
</body>
</html>