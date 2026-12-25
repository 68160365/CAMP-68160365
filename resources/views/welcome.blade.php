
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workshop HTML - FORM</title>

    <style>
    @import url('https://fonts.googleapis.com/css2?family=Anuphan:wght@100..700&display=swap');
        body {
            font-family: "Anuphan", sans-serif;
            margin: 30px;
            background-color: rgb(4, 139, 65);
        }

        h1 {
            text-align: center;
            font-size: 40px;
            margin-bottom: 30px;
        }

        form {
            width: 650px;
            margin: auto;
        }

        .form-group {
            display: grid;
            grid-template-columns: 250px 1fr;
            align-items: center;
            margin-bottom: 15px;
        }

        label {
            font-size: 25px;
        }

        input[type="text"],input[type="number"],input[type="date"] {
            width: 350px;
            height: 40px;
            font-size: 20px;
            box-sizing: border-box;
        }

        input[type="file"] {
            font-size: 20px;
        }

        textarea {
            width: 300px;
            height: 50px;
            font-size: 20px;
            resize: both;
        }

        select {
            width: 170px;
            height: 40px;
            font-size: 20px;
        }

        .option-group {
            font-size: 25px;
        }

        .option-group input {
            width: 20px;
            height: 20px;
        }

        .consent {
            margin-top: 50px;
            font-size: 25px;
        }

        .consent input {
            width: 20px;
            height: 20px;
        }

        .buttons {
            display: flex;
            justify-content: space-between;
            width: 600px;
            margin-top: 80px;
        }

        button {
            font-size: 22px;
            padding: 8px 20px;
            background-color: #a21c1c;
            color: #ffffff;
            border: none
            cursor: pointer;
        }

        button:hover {
            background-color: #731919;

        }

        .side-left {
            position: fixed;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 220px;
            height: auto;
        }

        .side-right {
            position: fixed;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 220px;
            height: auto;
        }

        .content {
            text-align: center;
            margin: 0 170px;
        }

    </style>
</head>





<body>

     <!-- รูปด้านซ้าย -->
    <img src="{{ asset('images/LeftSide.png') }}" class="side-left">

    <!-- รูปด้านขวา -->
    <img src="{{ asset('images/RightSide.png') }}" class="side-right">
    <h1 style="color:rgb(182, 255, 193)">Workshop #HTML - FORM</h1>


    <form action="#" method="post" enctype="multipart/form-data">

        <!-- ชื่อ -->
        <div class="form-group">
            <label for="fname">ชื่อ</label>
            <input type="text" id="fname" name="fname">
        </div>

        <!-- สกุล -->
        <div class="form-group">
            <label for="lname">สกุล</label>
            <input type="text" id="lname" name="lname">
        </div>

        <!-- วันเกิด -->
        <div class="form-group">
            <label for="birthday">วัน/เดือน/ปีเกิด</label>
            <input type="date" id="birthday" name="birthday">
        </div>

        <!-- อายุ -->
        <div class="form-group">
            <label for="age">อายุ</label>
            <input type="number" id="age" name="age">
        </div>

        <!-- เพศ -->
        <div class="form-group">
            <label>เพศ</label>
            <div class="option-group">
                <input type="radio" id="male"
                       name="gender" value="ชาย">
                <label for="male">ชาย</label>

                <input type="radio" id="female"
                       name="gender" value="หญิง">
                <label for="female">หญิง</label>
            </div>
        </div>

        <!-- รูปภาพ -->
        <div class="form-group">
            <label for="photo">รูป</label>
            <input type="file" id="photo" name="photo">
        </div>

        <!-- ที่อยู่ -->
        <div class="form-group">
            <label for="address">ที่อยู่</label>
            <textarea id="address" name="address"></textarea>
        </div>

        <!-- สีที่ชอบ -->
        <div class="form-group">
            <label for="color">สีที่ชอบ</label>
            <select id="color" name="color">
                <option value="แดง">สีแดง</option>
                <option value="ส้ม">สีส้ม</option>
                <option value="เหลือง">สีเหลือง</option>
                <option value="เขียว">สีเขียว</option>
                <option value="ฟ้า">สีฟ้า</option>
                <option value="น้ำเงิน">สีน้ำเงิน</option>
                <option value="ม่วง">สีม่วง</option>
                <option value="ดำ">สีดำ</option>
                <option value="ขาว">สีขาว</option>
            </select>
        </div>

        <!-- แนวเพลง -->
        <div class="form-group">
            <label>แนวเพลงที่ชอบ</label>
            <div class="option-group">
                <input type="radio" id="pop"
                       name="music" value="เพื่อชีวิต">
                <label for="pop">เพื่อชีวิต</label>

                <input type="radio" id="country"
                       name="music" value="ลูกทุ่ง">
                <label for="country">ลูกทุ่ง</label>

                <input type="radio" id="other"
                       name="music" value="อื่นๆ">
                <label for="other">อื่นๆ</label>
            </div>
        </div>

        <!-- ยินยอม -->
        <div class="consent">
            <input type="checkbox" id="consent"
                   name="consent" value="yes">

            <label for="consent">
                ยินยอมให้เก็บข้อมูล
            </label>
        </div>

        <!-- ปุ่ม -->
        <div class="buttons">
            <button type="reset">Reset</button>

            <button type="submit">Submit</button>
        </div>

    </form>

</body>
</html>
