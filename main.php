<?php


class StudentManager
{

    private $json_file_path = "students.json";
    public $students = [];

    // SAVE FILE MODULAR FUNCTION
    public function saveFile($data)
    {
        $json_encoded_data = json_encode($data);
        file_put_contents($this->json_file_path, $json_encoded_data);
    }


    public function __construct($json_file_path = "students.json")
    {
        $this->json_file_path = $json_file_path;
        $raw_data = file_get_contents($this->json_file_path);
        $this->students = json_decode($raw_data, true);
    }

    // INDEX
    public function getAllStudents()
    {
        // return the full json datas
        return $this->students;
    }

    // SHOW/EDIT
    public function getStudentById($id)
    {
        foreach ($this->students as $student) {
            if ($student['id'] == $id) {
                return $student;
            }
        }
        return "404 - Data Not Found";
    }


    // STORE 
    public function create($data)
    {
        // existing data + new json data 
        // uniwue id generator
        $new_id = 1;
        foreach ($this->students as $s) {
            if ($s['id'] >= $new_id) {
                $new_id = $s['id'] + 1;
            }
        }

        $new_record = [
            // "id" => count($this->students) + 1,
            "id" => $new_id,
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
    public function update($id, $data)
    {
        foreach ($this->students as $key => $value) {
            if ($value['id'] == $id) {
                $data['id'] = $id;
                $this->students[$key] = $data;
                $this->saveFile($this->students);
            }
        }
    }

    // DESTROY
    public function delete($id)
    {
        foreach ($this->students as $key => $value) {
            if ($value['id'] == $id) {
                array_splice($this->students, $key, 1);
                $this->saveFile($this->students);
            }
        }
    }
}


// CREATE TRIGGER 
if (isset($_POST['create'])) {

    // Email validation
    if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format. Please use a valid email address.";
        return;
    }

    // check if email exists 
    foreach ($students as $student) {
        if ($student['email'] == $_POST['email']) {
            echo "Email is already taken! Please use another email.";
            return;
        }
    }

    $obj = new StudentManager();
    $data = [
        'name' => $_POST['name'],
        'email' => $_POST['email'],
        'phone' => $_POST['phone'],
        'status' => $_POST['status']
    ];

    $obj->create($data);

    // echo json_encode([
    //     "status" => true,
    //     "message" => "Student Created Successfully"
    // ]);
    header("Location: index.php");
}

// UPDATE TRIGGER 
if (isset($_POST['edit'])) {

    // Email validation
    if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format";
        return;
    }

    $obj = new StudentManager();

    $data = [
        'id' => (int) $_POST['id'],
        'name' => $_POST['name'],
        'email' => $_POST['email'],
        'phone' => $_POST['phone'],
        'status' => $_POST['status']
    ];

    $obj->update($data['id'], $data);
    // echo json_encode([
    //     "status" => true,
    //     "message" => "Student Updated Successfully"
    // ]);
    header("Location: index.php");
}

// DELETE TRIGGER 
if (isset($_GET['delete']) && $_GET['delete'] == 1 && isset($_GET['id'])) {
    $obj = new StudentManager();
    $obj->delete($_GET['id']);
    header("Location: index.php");
}


