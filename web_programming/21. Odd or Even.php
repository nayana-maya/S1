<html>
<body>
<form method="GET">
enter a number:
<input type="number" name="num" required>
<input type="submit" value="check">
</form>
<?php
if(isset($_GET['num']))
{
  $n=$_GET['num'];
  if($n%2==0){

    echo "$n is even";
   }
   else{

   echo "$n is odd";
   }
}
?>
</body>
</html>
