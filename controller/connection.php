<?php

class connection{

    private $db_host = "localhost";
    private $db_user = "root";
    private $db_pass = "";
    private $db_name = "zingerzest";

    private $conn = false;
    private $mysql = "";
    private $result = array();

    public function __construct(){
        if(!$this->conn){
            $this->mysql = new mysqli($this->db_host , $this->db_user , $this->db_pass , $this->db_name);
            $this->conn = true;
            if($this->mysql->connect_error){
                array_push($this->result , $this->mysql->connect_error );
                return false;
            }else{
                return true;
            }
        }
    }


//     public function insert($tableName, $data = array()) {
//     if ($this->tableExist($tableName)) {

//         // Escape all values properly
//         foreach ($data as $key => $value) {
//             $escapedData[$key] = mysqli_real_escape_string($this->mysql, $value);
//         }

//         $table_columns = implode(",", array_keys($escapedData));
//         $table_values = "'" . implode("','", array_values($escapedData)) . "'";

//         $insert = "INSERT INTO $tableName ($table_columns) VALUES ($table_values)";
//         $execute = mysqli_query($this->mysql, $insert);

//         if ($execute) {
//             array_push($this->result, $this->mysql->insert_id);
//             echo "Data is Inserted";
//             return true;
//         } else {
//             echo "Data is not inserted";
//             array_push($this->result, $this->mysql->error);
//             return false;
//         }
//     } else {
//         echo "Table does not exist.";
//         return false;
//     }
// }

public function insert($tableName, $data = array()) {
    if ($this->tableExist($tableName)) {

        // Escape all values properly
        $escapedData = [];
        foreach ($data as $key => $value) {
            $escapedData[$key] = mysqli_real_escape_string($this->mysql, $value);
        }

        $table_columns = implode(",", array_keys($escapedData));
        $table_values = "'" . implode("','", array_values($escapedData)) . "'";

        $insert = "INSERT INTO $tableName ($table_columns) VALUES ($table_values)";
        $execute = mysqli_query($this->mysql, $insert);

        if ($execute) {
            $last_id = $this->mysql->insert_id;
            array_push($this->result, $last_id);
            // echo "Data is Inserted";
            return $last_id; // ✅ return correct ID instead of just `true`
        } else {
            echo "Data is not inserted";
            array_push($this->result, $this->mysql->error);
            return false;
        }
    } else {
        echo "Table does not exist.";
        return false;
    }
}



    // public function fetch($tableName , $row , $where = null ,$extras = ''){
    //     if($this->tableExist($tableName)){

    //         $fetch = "SELECT $row FROM $tableName";
    //         if(!is_null($where)){
    //             $fetch .= " where $where";
    //         }
    //          if (!empty($extras)) {
    //         $fetch .= " $extras";
    //          }

    //         $execute = mysqli_query($this->mysql , $fetch);
            
            
            
    //         if($execute){
    //             $data = mysqli_fetch_all($execute , MYSQLI_ASSOC);
    //             return $data;
               
    //         }else{
    //             echo "There is error in fetching data";
    //         }
    //     }


    // }

//     public function fetch($tableName, $columns = '*', $where = null, $extras = '')
// {
//     if ($this->tableExist($tableName)) {
//         $fetch = "SELECT $columns FROM $tableName";

//         if (!is_null($where)) {
//             // Automatically quote values in where condition if not already quoted
//             // e.g., convert: user_id = guest_xxxx  to: user_id = 'guest_xxxx'
//             $pattern = '/(=)\s*([^\s\'"]+)/';  // Matches = guest_xxx
//             $where = preg_replace_callback($pattern, function($matches) {
//                 $value = $matches[2];
//                 // If not numeric and not quoted, quote it
//                 if (!is_numeric($value) && !preg_match("/^'.*'$/", $value)) {
//                     $value = "'" . $value . "'";
//                 }
//                 return $matches[1] . ' ' . $value;
//             }, $where);

//             $fetch .= " WHERE $where";
//         }

//         if (!empty($extras)) {
//             $fetch .= " $extras";
//         }

//         $execute = mysqli_query($this->mysql, $fetch);

//         if ($execute) {
//             $data = mysqli_fetch_all($execute, MYSQLI_ASSOC);
//             return $data;
//         } else {
//             echo "Error in fetch query: " . mysqli_error($this->mysql);
//         }
//     }
// }


// tracking ky waqaat update kia tha
public function fetch($tableName, $columns = '*', $where = null, $extras = '')
{
    if ($this->tableExist($tableName)) {
        $fetch = "SELECT $columns FROM $tableName";

        if (!is_null($where)) {
            // Quote unquoted values
            $pattern = '/(=)\s*([^\s\'"]+)/';
            $where = preg_replace_callback($pattern, function ($matches) {
                $value = $matches[2];
                if (!is_numeric($value) && !preg_match("/^'.*'$/", $value)) {
                    $value = "'" . $value . "'";
                }
                return $matches[1] . ' ' . $value;
            }, $where);

            $fetch .= " WHERE $where";
        }

        if (!empty($extras)) {
            $fetch .= " $extras";
        }

        $execute = mysqli_query($this->mysql, $fetch);

        if ($execute && mysqli_num_rows($execute) > 0) {
            return mysqli_fetch_all($execute, MYSQLI_ASSOC);
        } else {
            return []; // Always return array to avoid undefined errors
        }
    } else {
        echo "Table `$tableName` does not exist.";
        return []; // Return empty array on error
    }
}

// public function fetch($tableName, $columns = '*', $where = null, $extras = '', $limit = null, $offset = null)
// {
//     if ($this->tableExist($tableName)) {
//         $fetch = "SELECT $columns FROM $tableName";

//         if (!is_null($where)) {
//             $pattern = '/(=)\s*([^\s\'"]+)/';
//             $where = preg_replace_callback($pattern, function ($matches) {
//                 $value = $matches[2];
//                 if (!is_numeric($value) && !preg_match("/^'.*'$/", $value)) {
//                     $value = "'" . $value . "'";
//                 }
//                 return $matches[1] . ' ' . $value;
//             }, $where);

//             $fetch .= " WHERE $where";
//         }

//         if (!empty($extras)) {
//             $fetch .= " $extras";
//         }

//         // Pagination handling
//         if ($limit !== null) {
//             $fetch .= " LIMIT " . intval($limit);
//             if ($offset !== null) {
//                 $fetch .= " OFFSET " . intval($offset);
//             }
//         }

//         $execute = mysqli_query($this->mysql, $fetch);

//         if ($execute && mysqli_num_rows($execute) > 0) {
//             return mysqli_fetch_all($execute, MYSQLI_ASSOC);
//         } else {
//             return [];
//         }
//     } else {
//         echo "Table `$tableName` does not exist.";
//         return [];
//     }
// }






    public function update($tableName, $data = array(), $where = null) {

    if ($this->tableExist($tableName)) {

        $requiredvalue = [];

        foreach ($data as $key => $value) {
            // Escape value to handle special characters (e.g., apostrophes)
            $escapedValue = mysqli_real_escape_string($this->mysql, $value);
            $requiredvalue[] = "`$key` = '$escapedValue'";
        }

        $set = implode(", ", $requiredvalue);

        $update = "UPDATE `$tableName` SET $set";

        if ($where !== null) {
            $update .= " WHERE $where";
        }

        $execute = mysqli_query($this->mysql, $update);

        if ($execute) {
            echo "DATA IS UPDATED SUCCESSFULLY";
            return true;
        } else {
            echo "Data is not updated: " . mysqli_error($this->mysql);
            return false;
        }
    }

}



    public function delete($tableName , $where){
        if($this->tableExist($tableName)){

            if(is_null($where)){
                echo "Please input the data to delete";
            }

            $delete = "DELETE FROM $tableName WHERE $where";
            $execute = mysqli_query($this->mysql , $delete);
            if($execute){
                echo "Data is deleted";
                return true;
            }else{
                echo "Data is not deleted";
                return false;
            }

        }
    }


    
        private function tableExist($table){
            $sql = "SHOW TABLES FROM `$this->db_name` LIKE '$table'";
            $table_db = mysqli_query($this->mysql , $sql);
            if($table_db){
                if($table_db->num_rows == 1){
                    return true;
                } else {
                    array_push($this->result , $table . " does not exist");
                    return false;
                }
            } else {
                array_push($this->result , "Query failed: " . $this->mysql->error);
                return false;
            }
        }
        
// public function customQuery($query) {
//     $result = mysqli_query($this->mysql, $query);
//     $data = [];
//     if ($result && mysqli_num_rows($result) > 0) {
//         while ($row = mysqli_fetch_assoc($result)) {
//             $data[] = $row;
//         }
//     }
//     return $data;
// }

// public function customQuery($query) {
//     $execute = mysqli_query($this->mysql, $query);
    
//     // First check if query succeeded
//     if ($execute === false) {
//         echo "Query failed: " . mysqli_error($this->mysql);
//         return false;
//     }

//     // Now you can safely use mysqli_num_rows
//     if (mysqli_num_rows($execute) > 0) {
//         return mysqli_fetch_all($execute, MYSQLI_ASSOC);
//     } else {
//         return false;
//     }
// }

public function customQuery($query) {
    $execute = mysqli_query($this->mysql, $query);
    
    if ($execute === false) {
        echo "Query failed: " . mysqli_error($this->mysql);
        return false;
    }

    // For SELECT
    if (stripos(trim($query), 'SELECT') === 0) {
        return mysqli_fetch_all($execute, MYSQLI_ASSOC);
    }

    // For INSERT, UPDATE, DELETE: just return true
    return true;
}

public function runQuery($sql) {
    $result = $this->conn->query($sql);

    if (!$result) {
        die("SQL Error: " . $this->conn->error);
    }

    return $result; // mysqli_result object
}



    


    public function __destruct(){
        if($this->conn){
            if($this-> mysql-> close()){
                $this->conn == false;
                return true;
            }else{
                return false;
            }
        }
    }
    
}

$obj = new connection();





?>

