<!DOCTYPE html>
<html>
<head>
    <title><?php echo $title; ?></title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; margin-top: 50px; }
        h1 { color: darkblue; }
        p { color: gray; }
    </style>
</head>
<body>
    <h1><?php echo $title; ?></h1>
    <h2>Welcome, <?php echo $name; ?> 👋</h2>
    <p>This is a simple page rendered using a <b>View</b> instead of only echo.</p>
</body>
</html>