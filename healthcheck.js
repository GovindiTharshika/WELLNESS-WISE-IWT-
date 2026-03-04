function health (){
    var cholesterolLevel = parseFloat (document.getElementById ("cholesterol").value);
    var systolicPressure = parseFloat (document.getElementById ("systolic").value);
    var diastolicPressure = parseFloat (document.getElementById ("diastolic").value);
    var bloodSugarLevel = parseFloat (document.getElementById ("bloodSugar").value);

    var healthStatus = checkHealth (cholesterolLevel, systolicPressure, diastolicPressure, bloodSugarLevel);
    var resultElement = document.getElementById ("result");
    resultElement.innerHTML = "Cholesterol Level: " + healthStatus.cholesterolResult + "<br>Blood Pressure Level: " + healthStatus.bloodPressureResult + "<br>Blood Sugar Level: " + healthStatus.bloodSugarResult;
}

function checkHealth (cholesterol, systolic, diastolic, bloodSugar){

    var result;

    if (cholesterol >= 180 && cholesterol <= 200){
        cholesterolResult = "Normal Cholesterol Level";
    }
    else if (cholesterol > 200) {
        cholesterolResult = "High Cholesterol";
    }
    else if (cholesterol < 180){
        cholesterolResult = "Low Cholesterol";
    }

    if (systolic < diastolic){
        alert ("Systolic pressure is greater than Diastolic pressure");
    }
    else if (systolic <= 120 && systolic >= 90 && diastolic >= 60 && diastolic <= 80){
        bloodPressureResult = "Normal Blood Pressure";
    }
    else if (systolic > 120 || diastolic > 80){
        bloodPressureResult = "High Blood Pressure";
    }
    else if (systolic < 90 || diastolic < 60){
        bloodPressureResult = "Low Blood Pressure";
    }

    if (bloodSugar >= 80 && bloodSugar <= 100){
        bloodSugarResult = "Normal Blood Sugar";
    }
    else if (bloodSugar < 80){
        bloodSugarResult = "Low Blood Sugar";
    }
    else if (bloodSugar > 100){
        bloodSugarResult = "High Blood Sugar";
    }

    return {
        cholesterolResult: cholesterolResult,
        bloodPressureResult: bloodPressureResult,
        bloodSugarResult: bloodSugarResult
    };
}