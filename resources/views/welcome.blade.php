<!DOCTYPE html>
<html>
    <head>
        <title>Workshop #HTML-FORM</title>
        <link rel="stylesheet" href="/css/mycss.css"/>
    </head>
    <body>
        <style>
            h1{
                color: green;
            }
        </style>

        <h1>Workshop #HTML-FORM</h1>

       <form>
        <table>
            <tr>
                <td><lable for="fname">ชื่อ</lable></td>
                <td><input type="text" id="fname" name="fname"></td>
            </tr>
            <tr>
                <td><lable for="lname">สกุล</label></td>
                <td><input type="text" id="lname" name="lname"></td>
            </tr>
            <tr>
                    <td><label for="bdate">วัน/เดือน/ปีเกิด</label></td>
                    <td><input type="date" id="bdate" name="bdate"></td>
                </tr>
                <tr>
                    <td><label for="age">อายุ</label></td>
                    <td><input type="text" id="age" name="age"></td>
                </tr>
                <tr>
                    <td>เพศ</td>
                    <td>
                        <input type="radio" id="male" name="gender" value="male">
                        <label for="male">ชาย</label>
                        <input type="radio" id="female" name="gender" value="female">
                        <label for="female">หญิง</label>
                    </td>
                </tr>
                <tr>
                    <td><label for="photo">รูป</label></td>
                    <td><input type="file" id="photo" name="photo"></td>
                </tr>
                <tr>
                    <td><label for="address">ที่อยู่</label></td>
                    <td><textarea id="address" name="address" rows="5" cols="23"></textarea></td>
                </tr>
                <tr>
                    <td><label for="color">สีที่ชอบ</label></td>
                    <td>
                        <select id="color" name="color">
                            <option value="red">สีแดง</option>
                            <option value="green">สีเขียว</option>
                            <option value="blue">สีน้ำเงิน</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>แนวเพลงที่ชอบ</td>
                    <td>
                        <input type="radio" id="forlife" name="music" value="forlife">
                        <label for="forlife">เพื่อชีวิต</label>
                        <input type="radio" id="lukthung" name="music" value="lukthung">
                        <label for="lukthung">ลูกทุ่ง</label>
                        <input type="radio" id="other" name="music" value="other">
                        <label for="other">อื่นๆ</label>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <br>
                        <input type="checkbox" id="consent" name="consent">
                        <label for="consent">ยินยอมให้เก็บข้อมูล</label>
                    </td>
                </tr>
                <tr>
                    <td>
                        <br><br>
                        <input type="reset" value="Reset">
                    </td>
                    <td>
                        <br><br>
                        <input type="submit" value="Submit">
                    </td>
                </tr>
            </table>
       </form>

    </body>
</html>
