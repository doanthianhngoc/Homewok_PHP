
const form = document.getElementById("formHocLuc");
const ketQua = document.getElementById("ketQua");

form.addEventListener("submit", function(event) {

    event.preventDefault();

    const formData = new FormData(form);

    fetch("xuly.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.text())
    .then(data => {

        // Xóa lỗi cũ
        document.getElementById("errYear").innerHTML = "";
        document.getElementById("errDiem1").innerHTML = "";
        document.getElementById("errDiem2").innerHTML = "";
        document.getElementById("errEmail").innerHTML = "";
        ketQua.innerHTML = "";

        // Tạo vùng tạm để đọc dữ liệu PHP trả về
        const temp = document.createElement("div");
        temp.innerHTML = data;

        // Đưa thông báo lỗi về đúng ô
        document.getElementById("errYear").innerHTML =
            temp.querySelector("#errYear")?.innerHTML || "";

        document.getElementById("errDiem1").innerHTML =
            temp.querySelector("#errDiem1")?.innerHTML || "";

        document.getElementById("errDiem2").innerHTML =
            temp.querySelector("#errDiem2")?.innerHTML || "";

        document.getElementById("errEmail").innerHTML =
            temp.querySelector("#errEmail")?.innerHTML || "";

        // Hiển thị kết quả
        const result = temp.querySelector("#result");
        if (result) {
            ketQua.innerHTML = result.innerHTML;
        }

    })
    .catch(error => {
        ketQua.innerHTML = "Không thể kết nối đến PHP!";
        console.log(error);
    });
});

// Reset form và xóa thông báo
document.getElementById("btnReset").addEventListener("click", function() {
    document.getElementById("errYear").innerHTML = "";
    document.getElementById("errDiem1").innerHTML = "";
    document.getElementById("errDiem2").innerHTML = "";
    document.getElementById("errEmail").innerHTML = "";
    ketQua.innerHTML = "";
});
