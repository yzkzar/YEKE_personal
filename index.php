<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personal Profile Generator</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
        }

        .container {
            width: 400px;
            margin: 50px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input[type="text"],
        input[type="number"],
        input[type="email"],
        textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color:  palevioletred;
            color: white;
            border: none;
            border-radius: 5px;
            cursor:pointer;
        }

        button:hover {
            background-color: black;
        }
    </style>

</head>

<body>

    <div class="container">

        <h2>Personal Profile</h2>

        <form action="./profile.php">

            <div class="form-group">
                <label for="name">Full Name:</label>
                <input type="text" id="name" name="name" placeholder="Enter Full Name">
            </div>

            <div class="form-group">
                <label for="age">Age:</label>
                <input type="number" id="age" name="age" placeholder="Enter Age">
            </div>

            <div class="form-group">
                <label for="course">Course/Program:</label>
                <input type="text" id="course" name="course" placeholder="Enter Course">
            </div>

            <div class="form-group">
                <label for="email">Email Address:</label>
                <input type="email" id="email" name="email" placeholder="Enter Email">
            </div>

            <div class="form-group">
                <label>Gender:</label>
                <input type="radio" name="gender" value="Female"> Female
                <input type="radio" name="gender" value="Male"> Male
            </div>

            <div class="form-group">
                <label>Hobbies:</label>
                <input type="checkbox" name="hobby"> Listening to Music<br>
                <input type="checkbox" name="hobby"> Playing Video Games<br>
                <input type="checkbox" name="hobby"> Dancing<br>
                <input type="checkbox" name="hobby"> Watching Kdrama<br>
                <input type="checkbox" name="hobby"> Sleeping
            </div>

            <div class="form-group">
                <label for="bio">Short Biography:</label>
                <textarea id="bio" name="bio" rows="4" placeholder="Write a short biography..."></textarea>
            </div>

            <div class="form-group">
                <label for="profile">Upload Profile Image:</label>
                <input type="file" id="profile" name="profile_image">
            </div>

            <div class="form-group">
                <button type="submit">Submit</button>
            </div>

        </form>

    </div>

</body>

</html