if(mysqli_num_rows($result) > 0){
    header("Location: index.html");
    exit();
}else{
    echo "Invalid Username or Password";
}