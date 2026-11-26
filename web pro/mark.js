function total()
{
    let m1 = Number(document.getElementById("m1").value);
    let m2 = Number(document.getElementById("m2").value);
    let m3 = Number(document.getElementById("m3").value);

    let sum = m1 + m2 + m3;
    let avg = sum / 3;

    let grade;

    if (avg >= 90)
        grade = "A";
    else if (avg >= 80)
        grade = "B";
    else if (avg >= 70)
        grade = "C";
    else if (avg >= 50)
        grade = "D";
    else
        grade = "Fail";

    document.getElementById("h3").innerHTML =
        "Total = " + sum + "<br>" +
        "Average = " + avg + "<br>" +
        "Grade = " + grade;
}