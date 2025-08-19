<!--Hello World!

<h1>Hello World!</h1>

<style>
    h1{
        color: blue:
    }
</style>

<script>
    alert("Hello World!")
</script> -->

<?php
    //echo "Hello World!";
    #echo "Hello World!";
    #
    /*echo "Hello World!";
    echo "Hello World!";
    */
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <!-- <h1>This is my first PHP page</h1> -->
    <?php
    //echo "Hello World!";
    //echo "Hello World!";

    // variable
    // $a = 5;
    // var_dump ($a);

    // var_dump ("john");
    // var_dump (3.14);
    // var_dump (true);
    // var_dump ([1, 2, 3,]);
    // var_dump (null);

    // variable scope

    $a = 5;
    // echo $a;

    function test()
    {
        static $a = 6;
        echo $a;
        echo "<br>";
        $a++;
    }

    // test ();
    // test ();
    test ();
    test ();
    // //  echo $a;

    // echo & print
    
    echo ("Hello! <br>"), ("Hello! <br>");
    echo "World! <br>", "World! <br>";
    print ("Hello! <br>");
    print "Hello! <br>";
    
    
    
    ?>

</body>
</html>