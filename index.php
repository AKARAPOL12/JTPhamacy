<!doctype html>
<html lang="en">
<?php 
include('page/connect.php');
date_default_timezone_set('UTC');
?>
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <!-- <script src="https://kit.fontawesome.com/46b7ceee20.js" crossorigin="anonymous"></script> -->
<script src="https://kit.fontawesome.com/c1991f3923.js" crossorigin="anonymous"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@200&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>
    <link rel="stylesheet" href="style.css">
    <title>Jittakadclinic</title>
</head>

<body>
    <style>
    * {
        font-family: 'Sarabun', sans-serif;
    }
    </style>

    <div class="social-icon-list">
        <div class="icon-group" id="print_page" data-bs-toggle="modal" data-bs-target="#exampleModal">
            <i class="fa-solid fa-print"></i>
            <span class="icon-text">
                ปริ้นฉลาก
            </span>
            <span class="icon-bg"></span>
        </div>
        <div class="icon-group" id="pill_page" data-bs-toggle="modal" data-bs-target="#exampleModal">
            <i class="fa-solid fa-pills"></i>
            <span class="icon-text">
                ข้อมูลยา
            </span>
            <span class="icon-bg"></span>
        </div>
        <div class="icon-group" id="customer_page" data-bs-toggle="modal" data-bs-target="#exampleModal">
            <i class="fa-solid fa-users"></i>
            <span class="icon-text">
                ข้อมูลลูกค้า
            </span>
            <span class="icon-bg"></span>
        </div>
        <div class="icon-group" id="history_page" data-bs-toggle="modal" data-bs-target="#exampleModal">
            <i class="fa-solid fa-list-ol"></i>
            <span class="icon-text">
                ประวัติ
            </span>
            <span class="icon-bg"></span>
        </div>
    </div>
    <script>
    $('#print_page').click(function() {
       
        $('#exampleModalLabel').html('ปริ้นฉลากยา');
        $('.modal-body').html(
            '<div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div>'
            );
        $.ajax({
            url: "page/print_page.php",
            type: "POST",
            cache: false,
            success: function(data) {
                $('.modal-body').html(data);
                $('.modal-footer').show();
                $('.modal-body').css('height','400px');
                $('.modal-body').css('overflow','scroll');
                const progress = document.getElementById("progress");
                const prev = document.getElementById("prev");
                const next = document.getElementById("next");
                const steps = document.querySelectorAll(".step");
             

                let currentStep = 1;

                next.addEventListener("click", () => {
                    currentStep++;

                    if (currentStep > steps.length) {
                        currentStep = steps.length;
                    }
                    // if(currentStep != 5){
                    //     $('#customer_page1').hide();
                    //     // $('#customer_page1').prop('disabled',true);
                    // }else{
                    //     $('#customer_page1').show();
                    //     // $('#customer_page1').prop('disabled',false);
                    // }
                    if (currentStep != 5) {
                        $('#finish').hide();
                        // $('#falseprint').show();
                        $('#trueprint').hide();
                    } else {
                        $('#finish').show();
                        // $('#falseprint').hide();
                        $('#trueprint').show();
                    }
                    $.ajax({
                        url: "page/print_page_step" + currentStep + ".php?type_pill_id="+$('#print_form #type_pill_id').val()+"&pill_id="+$('#print_form #pill_id').val()+"&queue_id="+$('#print_form #queue_id').val()+"",
                        type: "POST",
                        cache: false,
                        success: function(data) {
                            $('.page_step').html(data);
                            if(currentStep != 3 && currentStep != 4){
                            $('#next').prop('disabled',true);
                            }
                           
                        }
                    });

                    update();
                });

                prev.addEventListener("click", () => {
                    currentStep--;

                    if (currentStep < 1) {
                        currentStep = 1;
                    }
                    // if(currentStep != 5){
                    //     $('#customer_page1').hide();
                    //     // $('#customer_page1').prop('disabled',true);
                    // }else{
                    //     $('#customer_page1').show();
                    //     // $('#customer_page1').prop('disabled',false);
                    // }
                    if (currentStep != 5) {
                        $('#finish').hide();
                        // $('#falseprint').show();
                        $('#trueprint').hide();
                    } else {
                        $('#finish').show();
                        // $('#falseprint').hide();
                        $('#trueprint').show();
                    }
                    $.ajax({
                        url: "page/print_page_step" + currentStep + ".php?type_pill_id="+$('#print_form #type_pill_id').val()+"&pill_id="+$('#print_form #pill_id').val()+"&queue_id="+$('#print_form #queue_id').val()+"",
                        type: "POST",
                        cache: false,
                        success: function(data) {
                            $('.page_step').html(data);
                            if(currentStep != 3 && currentStep != 4){
                            // $('#next').prop('disabled',true);
                            }
                        }
                    });

                    update();
                });

                function update() {
                    steps.forEach((step, i) => {
                        if (i < currentStep) {
                            step.classList.add("active");
                        } else {
                            step.classList.remove("active");
                        }
                    });

                    const activeSteps = document.querySelectorAll(".active");

                    progress.style.width =
                        ((activeSteps.length - 1) / (steps.length - 1)) * 100 + "%";

                    if (currentStep === 1) {
                        prev.disabled = true;
                    } else if (currentStep === steps.length) {
                        next.disabled = true;
                    } else {
                        next.disabled = false;
                        prev.disabled = false;
                    }
                }
                $.ajax({
                    url: "page/print_page_step1.php",
                    type: "POST",
                    cache: false,
                    success: function(data) {
                        $('.page_step').html(data);
                        $('#next').prop('disabled',true);
                    }

                });
            }
        });
    })
    $('#pill_page').click(function() {
        $('#exampleModalLabel').html('ข้อมูลยา');
        $('.modal-body').html(
            '<div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div>'
            );
        $.ajax({
            url: "page/pill_page.php",
            type: "POST",
            cache: false,
            success: function(data) {
                $('.modal-body').html(data);
                $('.modal-footer').hide();
                $('.modal-body').css('height','100%');
                $('.modal-body').css('overflow','visible');
            }
        });
    })
    $('#customer_page').click(function() {
        $('#exampleModalLabel').html('ข้อมูลคนไข้');
        $('.modal-body').html(
            '<div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div>'
            );
        $.ajax({
            url: "page/customer_page.php",
            type: "POST",
            cache: false,
            success: function(data) {
                $('.modal-body').html(data);
                $('.modal-footer').hide();
                $('.modal-body').css('height','100%');
                $('.modal-body').css('overflow','visible');
            }
        });
    })
    <?php 
    $sql_dashboard = "SELECT phamacy_queue.*, phamacy_confirmpill.pill_id,phamacy_confirmpill.pill_name
    FROM `phamacy_queue`
    INNER JOIN `phamacy_confirmpill` ON `phamacy_queue`.`queue_id` = `phamacy_confirmpill`.`queue_id`
    WHERE `phamacy_queue`.`queue_status` = 1
    GROUP BY `phamacy_confirmpill`.`pill_id`, `phamacy_queue`.`queue_id`, phamacy_confirmpill.confirmpill_id";
    $query_dashboard = mysqli_query($con,$sql_dashboard);
    while($row_dashboard = mysqli_fetch_array($query_dashboard)){
       @$pill_name .= '"'.$row_dashboard['pill_name'].'",';
       $sql_pill_num = "SELECT * FROM `phamacy_queue` INNER JOIN phamacy_confirmpill ON phamacy_queue.queue_id = phamacy_confirmpill.queue_id WHERE phamacy_queue.queue_status = 1 AND phamacy_confirmpill.pill_id = '".$row_dashboard['pill_id']."'";
       $query_pill_num = mysqli_query($con,$sql_pill_num);
       $num_pill = mysqli_num_rows($query_pill_num);
       @$pill_num .= ''.$num_pill.',';
    }
    for($i = 0;$i <= 14;$i++){
        $date = date('Y-m-d', strtotime("-$i day"));
        @$date_dash .= '"'.$date.'",';
        $sql_pill_sales = "SELECT * FROM `phamacy_queue` INNER JOIN phamacy_confirmpill ON phamacy_queue.queue_id = phamacy_confirmpill.queue_id WHERE phamacy_queue.queue_status = 1 AND phamacy_confirmpill.time_confirmpill_upd LIKE '%".$date."%'";
        $query_pill_sales = mysqli_query($con,$sql_pill_sales);
        $num_pill_sales = mysqli_num_rows($query_pill_sales);
        @$line_saled .= ''.$num_pill_sales.',';
        $sql_pill_besales = "SELECT * FROM `phamacy_queue` INNER JOIN phamacy_confirmpill ON phamacy_queue.queue_id = phamacy_confirmpill.queue_id WHERE phamacy_queue.queue_status = '' AND phamacy_confirmpill.time_confirmpill_upd LIKE '%".$date."%'";
        $query_pill_besales = mysqli_query($con,$sql_pill_besales);
        $num_pill_besales = mysqli_num_rows($query_pill_besales);
        @$line_besales .= ''.$num_pill_besales.',';
    }
    ?>
    $('#history_page').click(function() {
        $('#exampleModalLabel').html('ประวัติการใช้งาน');
        $('.modal-body').html(
            '<div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div>'
            );
        $.ajax({
            url: "page/history_page.php",
            type: "POST",
            cache: false,
            success: function(data) {
                var randomColorGenerator = function () { 
                    
    return '#' + (Math.random().toString(16) + '0000000').slice(2, 8); 
                    
};
                $('.modal-body').html(data);
                $('.modal-footer').hide();
                $('.modal-body').css('height','100%');
                $('.modal-body').css('overflow','visible');
                const xValues = [<?=@$pill_name?>];
                const yValues = [<?=@$pill_num?>];
                const barColors = [
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                    randomColorGenerator(),
                ];

                new Chart("myChart", {
                    type: "doughnut",
                    data: {
                        labels: xValues,
                        datasets: [{
                            backgroundColor: barColors,
                            data: yValues
                        }]
                    },
                    options: {
                        legend: {
            display: false  // Hide the legend
        },
        tooltips: {
            callbacks: {
                label: function(tooltipItem, data) {
                    var label = data.labels[tooltipItem.index] || '';
                    if (label) {
                        label += ': ';
                    }
                    label += Math.round(data.datasets[tooltipItem.datasetIndex].data[tooltipItem.index] * 100) / 100;
                    return label;
                }
            }
        }
                    }
                });
                const xValues1 = [<?=@$date_dash?>];
                const yValues1 = [<?=@$line_saled?>];
                const yValues2 = [<?=@$line_besales?>];

                new Chart("myChart1", {
                    type: "line",
                    data: {
                        labels: xValues1,
                        datasets: [
                            {
                            fill: false,
                            lineTension: 0,
                            backgroundColor: randomColorGenerator(),
                            borderColor: randomColorGenerator(),
                            data: yValues1
                        },
                            {
                            fill: false,
                            lineTension: 0,
                            backgroundColor: randomColorGenerator(),
                            borderColor: randomColorGenerator(),
                            data: yValues2
                        },
                    ]
                    },
                    options: {
                        legend: {
                            display: false
                        },
                        scales: {
                            yAxes: [{
                                ticks: {
                                    min: 0,
                                    max: 100
                                }
                            }],
                        }
                    }
                });

            }
        });
    })
    </script>

    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" data-bs-backdrop="static"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen  ">
            <div class="modal-content bg-white">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body bg-white">

                </div>
                <div class="modal-footer ">
                    <div class="col-12">
                    <div class="row">
                        <div class="col-7">
                            <button class="btn btn-sick " id="finish" style="background:#A9CCE3;display:none;">
                                เสร็จสิ้นและบันทึก</button>
                                <script>
                                    $('#finish').click(function(){
                                        $.ajax({
                url: "page/action.php?case=finishprint&queue_id="+$('#print_form #queue_id').val()+"",
                type: "POST",
                cache: false,
                success: function(data) {
                    location.reload();
                    
                }
            });
                                    })
                                </script>
                            <a href="testpdf/printpdf.php" id="trueprint" target="_blank" style="display:none;"
                                class="btn btn-danger  btn-sick"><i class="fa-solid fa-print"></i> ออกฉลากยา</a>
                            <button class="btn btn-danger btn-sick " id="falseprint" style="display:none;background:red"
                                disabled> ออกฉลากยา</button>
                        </div>
                        <div class="col-5">
                            <button class="btn1 btn-sick float-end" id="next" disabled>Next</button>
                            <button class="btn1 btn-sick float-end" id="prev" disabled>Prev</button>
                        </div>
                    </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>


    <style>
        :root{
            
        }
    .modal-body {
        height: 400px;
        overflow: scroll;
    }

    .btn {

        margin: 10px;
        padding: 8px 30px;

        font-size: 14px;
        border-radius: 10px;
        border: 0;
        cursor: pointer;
        transition: transform 0.2s ease-in-out;
        outline: none;
    }

    .btn-sick1 {
        font-size: 13pt;
        width: 120px;
        padding-right: 7px;
        padding-left: 7px;
    }
    * {
            font-size: 12pt;
        }
    @media (min-width:320px) {
        * {
            font-size: 8pt;
        }

        .btn-sick {
            font-size: 8pt;
            padding-right: 10px;
            padding-left: 10px;
        }

        .btn-sick1 {
            font-size: 7pt;
            width: 120px;
            padding-right: 7px;
            padding-left: 7px;
        }
    }

    @media (min-width:768px) {
        * {
            font-size: 9pt;
        }

        .btn-sick {
            font-size: 9pt;
            padding-right: 10px;
            padding-left: 10px;
        }

        .btn-sick1 {
            font-size: 9pt;
            width: 120px;
            padding-right: 7px;
            padding-left: 7px;
        }
    }

    @media (min-width:1280px) {
        * {
            font-size: 12pt;
        }
        .btn-sick {
            font-size: 12pt;
            padding-right: 10px;
            padding-left: 10px;
        }

        .btn-sick1 {
            font-size: 12pt;
            width: 150px;
            padding-right: 7px;
            padding-left: 7px;
        }
    }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>
</body>

</html>