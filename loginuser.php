<html>
<head>
    <style>
        .wrapper {
            width:60%;
            height: auto;
            display: flex;
            justify-content: space-between;
            font-family: poppins;
            padding-top: 10PX;
            margin-left: 50px;
            height: 447px;
            position:relAtive;
            box-shadow: 00 00 20px  #1a237e;
            backdrop-filter: blur(10px);
            color:#000;
            border-radius: 10px;
            margin-left:250px;
        }

        .wrapper .left{
        margin-top: -85px;
           transform: translateY(70px);
           max-width: 600px;
           margin-left: 30px;
           
           
        }

        .wrapper .right {

            padding-left: 20px;
        }
        .wrapper .left img{
            border-radius:10px;
            padding-top:30px;     
        }
        .wrapper .input-box{
    position: relative;
    width:100%;
    height:50px;
    margin:30px 0;

}

.input-box input{
    width:100%;
    height:100%;
    background: transparent;
   border:none;
   outline:none;
   border:2px solid rgba(14, 1, 1, 0.2);
   border-radius: 40px; 
   font-size: 16px;
   color:#000;
   padding:20px 45px 20px 20px;
}

.input-box input::placeholder{
    color:#000;
}

.input-box i{
    position: absolute;
    right:20px;
    top:50%;
    transform:translateY(-50%);
    font-size: 20px;

}
.wrapper .remember-forgot{
    display: flex;
    justify-content: space-between;
    font-size: 14.5px;
    margin:-15px 0 15px;
}

.remember-forgot label input{
    accent-color: #000;
    margin-right: 3px;
}

.remember-forgot a{
    color:#000;
    text-decoration: none;

}

.remember-forgot a:hover{
    text-decoration: underline;

}

.wrapper .btn{
    width: 100%;
    height: 45px;
    background: #1a237e;;
    border:none;
    outline: none;
    border-radius: 40px;
    box-shadow: 0 0 10px rgba(0,0,0,.1);
    cursor: pointer;
    font-size: 16px;
    color:#fff;
    font-weight: 600;
    
}

.wrapper .register-link{
    font-size: 14.5px;
    text-align: center;
    margin:20px 0 15px;
}

.register-link p a{
    color:#000;
    text-decoration: none;
    font-weight: 600;
}

.btn a{
    color:#333;
    text-decoration: none;
    font-weight: 600;
}

.btn a:hover{
    text-decoration: underline;
}

.register-link p a:hover{
    text-decoration: underline;

}
.wrapper .hello{
    padding-left: 140px;

}
@media screen and (max-width: 1200px) {
    .wrapper {
        width: 80%;
        margin-left: 100px;
    }

    .wrapper .left {
        margin-top: -50px;
        transform: translateY(30px);
        margin-left: 20px;
    }

    .wrapper .right {
        padding-left: 10px;
    }

    .wrapper .hello {
        padding-left: 80px;
    }
}

@media screen and (max-width: 992px) {
    .wrapper {
        width: 90%;
        margin-left: 50px;
    }

    .wrapper .left {
        margin-top: -40px;
        transform: translateY(20px);
        margin-left: 15px;
    }

    .wrapper .right {
        padding-left: 10px;
    }

    .wrapper .hello {
        padding-left: 50px;
    }
}

@media screen and (max-width: 768px) {
    .wrapper {
        width: 95%;
        flex-direction: column;
        margin-left: 30px;
    }

    .wrapper .left {
        margin-top: 0;
        transform: none;
        margin-left: 0;
        text-align: center;
    }

    .wrapper .right {
        padding-left: 0;
        margin-top: 20px;
    }

    .wrapper .hello {
        padding-left: 0;
    }
}

@media screen and (max-width: 576px) {
    .wrapper {
        width: 100%;
        margin-left: 0;
        box-shadow: none;
    }

    .wrapper .left img {
        width: 250px;
        height: 350px;
    }

    .wrapper .right {
        padding: 10px;
    }

    .wrapper .hello {
        text-align: center;
        padding-left: 0;
    }

    .input-box input {
        font-size: 14px;
        padding: 15px 35px 15px 15px;
    }

    .btn {
        height: 40px;
        font-size: 14px;
    }

    .register-link p a {
        font-size: 12px;
    }
}

    </style>
     
</head>
<body>
    <br><br><br>
    <section class="wrapper">
        <div class="left">
            <img src="img/leave1.jpeg" width="300px"height="400px">
        </div>
       
        <div class="right">
        <form action="loginuserback.php" method="post">
            <center><h1>LOGIN</h1></center>
        <div class="input-box">
            <input type="Employee code" placeholder="Employee Id" name="Employeecode" required >
        </div>
        <div class="input-box">
            <input type="password" placeholder="password" name="password"required>
        </div>
        <div >
            <input type="submit" value="Login" name="login" class="btn">
        </div><br>
        <div>
            <center><h3> if you don't have account?please </h3></center><a href="empreg.php"><center>REGISTER</center></div>
      </form>
            
        </div>
        </section>
        

    </body>
</html>