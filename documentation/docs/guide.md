# Work in progress

# Quick guide

### Form

  All pages must include at least once the header, path: /asset/template/header.php

  Header is the most important file, includes the role check function to grant acces, has all the styles required for styles of the components, shows the sidebar depending of the role of the user, etc.

  After the header you must include whichever files are required for the functioning of the page: getter, display, etc. Including the db file. 

  This db file, if it shows feedback to the user, must be included after every other file and beafore the start of the form:

      <?php 
        require header.php; 
        // other files to include;
      ?> 

      <div>
        <?php require db/xxxx.php ;?>
       
        <form action="">
          // content of the form
        </form>
      </div>

  As you can see, the action is left empty since when you will click to submit it will recharge the page.

  The use of the footer is optional but recomendable.


### DB

  All pages must include at least once the db connect function, path: /asset/db_connect.php

  Since the files will be joined to the form files, it is necessary to check if the form has been submited, to avoid null values and errors on the database.

  You may add some variables that can be used in the form file and the db file, such as: error, values of the inputs, etc...

  The connection to the database will only be initialized after checked the submit of the form, and the handle of errors of the inputs.

  If the files must show a feedback to the user you will add it after closing the connection and beafore closing the if.

  Ex of a db file:

      <?php 
        require_once asset/db_connect.php;

        $error = [];
        
        $input_name = $_POST["input_name"] ?? "";

        if($_SERVER["REQUEST_METHOD"] == "POST"){

          // validate for error in inputs

          if(error){
            $error["input_name"] = // error description
          }  

          if(empty($error)){

            $conn = get_connection();

            //  logic

            $conn->close();
          }
        }
      ?>

Ex of feedback:

      // ...

      $executed = $stmt->execute() // returns true if it was executed
      $affected_rows = $stmt->affected_rows // returns the number of rows affected by the query

      $conn->close();
      
      if($executed && $affected_rows > 0){ ?>
        <!-- Positive feedback -->
      <?php } else { ?> 
        <!-- Negative feedback -->
      <?php { 
        // close any open brackets
      ?>

