<?php
    class Person {
        protected string $name;
        protected int $age;

        public function __construct(string $name, int $age) {
            $this->name = $name;
            $this->age = $age;
        }

        public function introduce(): void {
            echo "Tên: $this->name, Tuổi: $this->age";
        }
    }

    class Student extends Person {
        private string $studentId;

        public function __construct(string $name, int $age, string $studentId) {
            parent::__construct($name, $age);
            $this->studentId = $studentId;
        }

        public function introduce(): void {
            parent::introduce();
            echo ", Mã sinh viên: $this->studentId";
        }
    }

    $student = new Student("Nguyễn Văn A", 20, "SV001");
    $student->introduce();
?>