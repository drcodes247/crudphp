<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP BOOTSTRAP MODAL CRUD</title>
    <link rel="stylesheet" href="../bootstrap-5.2.3/dist/css/bootstrap.min.css">
</head>
<body>

 <!-- Modal  -->
<div class="modal fade" id="completeModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-title" id="exampleModalLabel">New User</div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="completename">Name</label>
                    <input type="text" class="form-control" id="completename" placeholder="Your Name">
                </div>
                <div class="form-group">
                    <label for="completemail">Email</label>
                    <input type="email" class="form-control" id="completemail" placeholder="Enter Email">
                </div>
                <div class="form-group">
                    <label for="completemobile">Mobile</label>
                    <input type="text" class="form-control" id="completemobile" placeholder="Enter Mobile">
                </div>
                <div class="form-group">
                    <label for="completeplace">Place</label>
                    <input type="text" class="form-control" id="completeplace" placeholder="Enter Address">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-dark" onclick="adduser()">Submit</button>
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>


<div class="container my-3">
    <h1 class="text-center">PHP CRUD Operations using Bootstrap Modal</h1>
    <!-- Button trigger button -->
 <button type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#completeModal">
    Add New Users
 </button>
</div>

<!-- bootstrap javascript (bundle includes Popper) -->
<script src="../bootstrap-5.2.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- jQuery (required by the page's AJAX code) -->
<script src="./jquery-3.7.1.min.js"></script>


<script>
    function adduser(){
        var nameAdd=$('#completename').val();
        var emailAdd=$('#completemail').val();
        var mobileAdd=$('#completemobile').val();
        var placeAdd=$('#completeplace').val();

        $.ajax({
            url:"insert.php",
            type:"post",
            data:{
                    nameSend:nameAdd,
                    emailSend:emailAdd,
                    mobileSend:mobileAdd,
                    placeSend:placeAdd
                },
            success:function(data, status){
                //function to display data
                console.log(status);
            }
        })
    }
</script>
</body>
</html>