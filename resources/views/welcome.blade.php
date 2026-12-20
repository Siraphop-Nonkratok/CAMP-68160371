<!DOCTYPE html>
<html>

<head>
    <h1>Workshop #HTML-FORM</h1>
    <link rel="stylesheet" href="../../public/asset/mystyle.css">
    <style>
        body {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            margin: 0;
        }
    </style>
</head>

<body>
    <form>
        <table>
            <tr>
                <td><label for="name">ชื่อ &emsp; </label></td>
                <td><input type="text" id="name" name="name"></td>
            </tr>
            <tr>
                <td><label for="last">สกุล &emsp; </label></td>
                <td><input type="text" id="last" name="last"></td>
            </tr>
            <tr>
                <td><label for="date">วัน/เดือน/ปีเกิด &emsp; </label></td>
                <td><input type="date"></td>
            </tr>
            <tr>
                <td><label for="age">อายุ &emsp; </label></td>
                <td><input type="text" id="age" name="age"></td>
            </tr>
            <tr>
                <td><label for="gender">เพศ &emsp; </label></td>
                <td><input type="radio" id="male" name="gender" value="male">
                    <label for="male">ชาย</label>
                    <input type="radio" id="female" name="gender" value="female">
                    <label for="female">หญิง</label>
                </td>
            </tr>
            <tr>
                <td><label for="myphoto">รูป</label></td>
                <td><input type="file" id="myphoto" name="myphoto"></td>
            </tr>
            <tr>
                <td><label for="address">ที่อยู่ &emsp; </label></td>
                <td>
                    <textarea rows="8" cols="25"></textarea>
                </td>
            </tr>
            <tr>
                <td><label for="colors">สี &emsp; </label></td>
                <td><select id="colors" name="colors">
                        <option value="red">สีแดง</option>
                        <option value="green">สีเขียว</option>
                        <option value="blue">สีฟ้า</option>
                        <option value="yellow">สีเหลือง</option>
                    </select></td>
            </tr>
            <tr>
                <td><label for="genre">แนวเพลงที่ชอบ &emsp; </label></td>
                <td><input type="radio" id="song1" name="genre" value="song1">
                    <label for="song1">เพื่อชีวิต</label>
                    <input type="radio" id="song2" name="genre" value="song2">
                    <label for="song2">ลูกทุ่ง</label>
                    <input type="radio" id="song3" name="genre" value="song3">
                    <label for="song3">อื่นๆ</label>
                </td>
            </tr>
            <tr>
                <td><input type="checkbox" id="agree" name="agree" value="agree">
                    <label for="agree">ยินยอมให้เก็บข้อมูล</label>
                </td>
            </tr>
            <tr>
                <td><input type="reset" value="Reset"></td>
                <td><input type="submit" value="Submit"></td>
            </tr>
        </table>
    </form>
</body>

</html>
