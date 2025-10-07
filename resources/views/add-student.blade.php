<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Student - Dark Edition</title>
<link rel="stylesheet" href="/css/add.css">

    <style>
      
    </style>
</head>
<body>
    <div class="danger-warning">⚠️ DANGER ZONE ⚠️</div>
    
    <div class="container">
        <h1>ADD NEW STUDENT</h1>
        <form action="" method="post">
            @csrf
            <div class="input-group">
                <input type="text" name="name" placeholder="Enter Name" required>
            </div>
            <div class="input-group">
                <input type="text" name="email" placeholder="Enter Email" required>
            </div>
            <div class="input-group">
                <input type="text" name="phone" placeholder="Enter Phone" required>
            </div>
            <a href="/list">
                 <button type="submit">ADD STUDENT</button>
            </a>
           
        </form>
    </div>

   <script src="/js/add.js"></script>
</body>
</html>