
function calculateBMI (){
    var age = parseFloat (document.getElementById ("age").value);
    var height = parseFloat (document.getElementById ("height").value);
    var weight = parseFloat (document.getElementById ("weight").value);

    var bmiResult = calcBMI (age, height, weight);
    var resultElement = document.getElementById ("result");
    resultElement.innerHTML = "BMI: " + bmiResult.bmi + "<br>Status: " + bmiResult.status;
}

function calcBMI (age, height, weight)
{
    var bmi = weight/(height*height);

    var healthyRange;

    if (age >= 2 && age < 19){
        var bmiRanges = {
            2: {min: 14.8, max: 18.2},
            3: {min: 14.4, max: 17.4},
            4: {min: 14, max: 17},
            5: {min: 13.8, max: 16.8},
            6: {min: 13.6, max: 17},
            7: {min: 13.6, max: 17.4},
            8: {min: 13.8, max: 18},
            9: {min: 14, max: 18.6},
            10: {min: 14.2, max: 19.4},
            11: {min: 14.5, max: 20.2},
            12: {min: 15, max: 21},
            13: {min: 15.5, max: 21.8},
            14: {min: 16, max: 22.6},
            15: {min: 16.5, max: 23.5},
            16: {min: 17.2, max: 24.2},
            17: {min: 17.6, max: 24.8},
            18: {min: 18.2, max: 25.6},
        };
        healthyRange = bmiRanges [age];
    }
    else if (age >= 19){
        healthyRange = {min: 18.5, max: 25};
    }
    else {
        return "Invalid age";
    }

    var status;

    if (bmi < healthyRange.min){
        status = "Underweight";
    }
    else if (bmi > healthyRange.max){
        status = "Overweight";
    }
    else {
        status = "Healthy";
    }

    return {
        bmi: bmi.toFixed (2),
        status: status
    };
}
