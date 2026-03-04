<!DOCTYPE html>
<html lang="en">
<head>
       <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title> My Profile </title>
       </head>
    <body>

          <div class="navbar">
             <span>LOGO</span>
                 <div>
                    <a href="#">Home</a>
                    <a href="#">Course</a>
                    <a href="#">Resources</a>
                    <a href="#" class="profile-link">John Wick</a>
                 </div>
      </div>

     <div class="profile-container">
         <div class="profile-header">
           <img src="https://via.placeholder.com/80" alt="Profile Picture">
            <div class="info">
               <h2 id="name">John Wick</h2>
               <p id="email">JWick@gmail.com</p>
               <p>Student</p>
              </div>
           <button onclick="enableEditing()">Edit Profile</button>
    </div>
    <div class="editable">
        <label for="edit-name">Name</label>
        <input type="text" id="edit-name" value="John Wick">
        <label for="edit-email">Email</label>
        <input type="email" id="edit-email" value="JWick@gmail.com">
        <button onclick="saveChanges()">Save Changes</button>
    </div>

    <div class="stats-container">
        <div class="stats-box">
            <h3>0</h3>
            <p>Activities Done:</p>
        </div>
        <div class="stats-box">
            <h3>0</h3>
            <p>Activities Missed:</p>
        </div>
        <div class="stats-box">
            <h3>0</h3>
            <p>To Do:</p>
        </div>
       
    </div>

    <div class="profile-container">
        <!-- ... navbar and other elements ... -->
        <div class="information">
            <h3>Information</h3>
            <form method="post" action="update_profile.php">
                <fieldset>
                    <legend>Personal Information</legend>
                    <div class="profile-field">
                        <label for="full-name">Full Name:</label>
                        <input type="text" id="full-name" value="<?php echo isset($user['full_name']) ? $user['full_name'] : ''; ?>" disabled>
                    </div>
                    <div class="profile-field">
                        <label for="age">Age:</label>
                        <input type="number" id="age" value="<?php echo isset($user['age']) ? $user['age'] : ''; ?>" disabled>
                    </div>
                    <div class="profile-field">
                        <label for="dob">Date of Birth:</label>
                        <input type="date" id="dob" value="<?php echo isset($user['dob']) ? $user['dob'] : ''; ?>" disabled>
                    </div>
                    <div class="profile-field">
                        <label for="school">School Attending:</label>
                        <input type="text" id="school" value="<?php echo isset($user['school']) ? $user['school'] : ''; ?>" disabled>
                    </div>
                    <div class="buttons">
                        <button class="edit-btn" onclick="enableEditing()">Edit</button>
                        <button class="save-btn" onclick="saveChanges()" disabled>Save</button>
                    </div>
                </fieldset>
            </form>
        </div>
    </div>
        </fieldset>
        
        <script>
            function enableEditing() {
                // Enable all input fields and the Save button
                document.querySelectorAll('fieldset input').forEach(input => input.disabled = false);
                document.querySelector('.save-btn').disabled = false;
            }
        
            function saveChanges() {
                // Disable all input fields and the Save button
                document.querySelectorAll('fieldset input').forEach(input => input.disabled = true);
                document.querySelector('.save-btn').disabled = true;
        
                // Example: Alerting updated values (you can replace this with a save logic)
                const fullName = document.getElementById('full-name').value;
                const age = document.getElementById('age').value;
                const dob = document.getElementById('dob').value;
                const school = document.getElementById('school').value;
        
                alert(`Saved:
        Full Name: ${fullName}
        Age: ${age}
        Date of Birth: ${dob}
        School: ${school}`);
            }
        </script>
    </div>
</div>

<script>
    function enableEditing() {
        document.querySelector('.editable').style.display = 'block';
    }

    function saveChanges() {
        const name = document.getElementById('edit-name').value;
        const email = document.getElementById('edit-email').value;
        document.getElementById('name').textContent = name;
        document.getElementById('email').textContent = email;
        document.querySelector('.editable').style.display = 'none';
        alert('Profile updated!');
    }
</script>
<style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background-color: #faf9f8;
  }
  .navbar {
      background-color: #8f8b09;
      color: white;
      padding: 15px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
  }
  .navbar a {
      color: white;
      text-decoration: none;
      margin-left: 15px;
  }
  .profile-container {
      max-width: 1000px;
      margin: 20px auto;
      padding: 20px;
      background: white;
      border-radius: 10px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  }
  .profile-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
  }
  .profile-header img {
      width: 80px;
      height: 80px;
      border-radius: 50%;
  }
  .profile-header .info {
      flex-grow: 1;
      margin-left: 20px;
  }
  .profile-header button {
      background-color: #4000ff;
      color: white;
      padding: 10px 15px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
  }
  .stats-container {
      display: flex;
      justify-content: space-between;
      margin-top: 20px;
  }
  .stats-box {
      text-align: center;
      padding: 15px;
      background: #f0f0f0;
      border-radius: 8px;
      flex: 1;
      margin: 5px;
  }
  .stats-box h3 {
      margin: 0;
      color: #007bff;
  }
  .stats-box p {
      margin: 5px 0 0;
  }
  .trends-container {
      margin-top: 20px;
  }
  .trends-container h3 {
      margin-bottom: 15px;
  }
  .chart-placeholder {
      height: 200px;
      background: #e9ecef;
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #48443f;
      font-size: 18px;
  }
  .editable {
      display: none;
  }
  .editable input {
      width: 100%;
      padding: 5px;
      margin: 5px 0;
      border: 1px solid #ccc;
      border-radius: 5px;
  }
  
     </style>

</body>
</html>
