
<?php
class Student {
    public string $id;
    public string $name;
    public int $age;

    public function __construct($id, $name, $age) {
        $this->id = $id;
        $this->name = $name;
        $this->age = $age;
    }

    public function showInfo(): void {
        echo "<div class='card p-3 shadow-sm'>";			
        echo "<h5 class='text-primary'> Thông tin sinh viên</h5>";		
        echo "<p><b>Mã sinh viên:</b> {$this->id}</p>";	
        echo "<p><b>Tên:</b> {$this->name}</p>";			
        echo "<p><b>Tuổi:</b> {$this->age}</p>";			
        echo "</div>";	
    }
}

$sv1 = new Student(
    $_POST['id'],
    $_POST['name'],
    (int)$_POST['age']
);
?>
