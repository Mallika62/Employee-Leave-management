
<html>
    <head>
        <style>
            .container{
                width:300px;
                height:300px;
                color:black;
                border-radius: 8px;
                box-shadow: 0 0 20px #1a237e;
                background-color:white;
                /* margin:300px; */
                /* justify-content: center; */
                /* align-items: center; */
                padding:40px;
                margin-left:35%;
                margin-top:10%;
            }
            button{
                background-color:#1a237e;
                color:white;
                margin-left:60px;
                font-size:15px;
            }
            h2{
                text-align:center;
            }
            </style>

</head>

 <body>

    <div class="container">
        <h2 ><u>Image Uploading</u></h2>
    <form action="upload_image.php" method="post" enctype="multipart/form-data">

    <input type="text" name="employee_code" required placeholder="Employee id"><br><br>
    <p>Upload your image:</p>
    <input type="file" name="image" accept="image/*" required><br><br><br>
    <button type="submit">Upload</button>
    </form>
</div>
</body>
</html>