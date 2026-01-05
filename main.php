<?php


class StudentManager{

    private $json_file_path = "students.json";
    public $students = [];

    // SAVE FILE MODULAR FUNCTION
    public function saveFile($data){
        $json_encoded_data = json_encode($data);
        file_put_contents($this->json_file_path, $json_encoded_data);
    }




    public function __construct($json_file_path = "students.json") {
        $this->json_file_path = $json_file_path;
        $raw_data = file_get_contents($this->json_file_path);
        $this->students = json_decode($raw_data, true);
    }

    // INDEX
    public function getAllStudents(){
        // return the full json datas
        return $this->students;
    }

    // SHOW
    public function getStudentById($id) {
        foreach ($this->students as $student) {
            if ($student['id'] == $id) {
                return $student;
            }
        }
        return "404 - Data Not Found"; 
    }


    // STORE 
    public function create($data){
        // existing data + new json data 

        $new_record = [
                    // 10 + 1 = 11
            "id" => count($this->students) + 1,
            "name" => $data['name'],
            "email" => $data['email'],
            "phone" => $data['phone'],
            "status" => $data['status']
        ];


        $total_data = $this->getAllStudents();
        array_push($total_data, $new_record);
        $this->saveFile($total_data);
    }

    // UPDATE
    public function update($id, $data){
        foreach ($this->students as $key => $value) {
            if ($value['id'] == $id) {
                $this->students[$key] = $data;
                $this->saveFile($this->students);
            }
        }
    }

    // DESTROY
    public function delete($id){
        foreach($this->students as $key => $value){
            if($value['id'] == $id){
                array_splice($this->students, $key, 1);
                $this->saveFile($this->students);
            }
        }
    }
}

// CREATE TRIGGER 
if(isset($_POST['create_student'])){
    $obj = new StudentManager();
    $obj->create($_POST);
    echo json_encode([
        "status" => true,
        "message" => "Student Created Successfully"
    ]);
}

// UPDATE TRIGGER 


