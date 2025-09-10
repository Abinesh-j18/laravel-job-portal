@extends('layouts.app')

@section('content')

<section>
   <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>

    .container {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 20px;
    background-color: #f4f4f4;
    
    
}


    .business-jobs-section .info-container {
    max-width: 48%;
    padding: 20px;
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    margin-left: 20px;
    flex: 1;
    text-align: justify;
}
.section {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    width: 100%;
    max-width: 1200px;
    margin-top: 20px;
    gap: 20px;
}

/* Chart Containers */
.chart-container {
    flex: 1;
    min-width: 400px;
    max-width: 48%;
    padding: 15px;
    background: white;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    text-align: center;
}

/* Sidebar Styles */
.sidebar {
    width: 200px;
    position: fixed;
    top: 0;
    left: 0;
    height: 100%;
    background-color: #2c3e50;
    padding: 20px;
    color: white;
    transition: width 0.3s ease;
}

.sidebar h2 {
    text-align: center;
    font-size: 22px;
    margin-bottom: 20px;
}

.sidebar a {
    display: block;
    text-decoration: none;
    padding: 10px;
    color: white;
    font-size: 18px;
    margin-bottom: 10px;
    border-radius: 4px;
    transition: background-color 0.3s;
}

.sidebar a:hover {
    background-color: #34495e;
}

/* Responsive Sidebar */
@media (max-width: 900px) {
    .container {
        margin-left: 0;
        padding: 10px;
    }

    .section {
        flex-direction: column;
        align-items: center;
    }

    .chart-container {
        max-width: 90%;
    }

    .business-jobs-section .info-container {
        max-width: 90%;
        margin-left: 0;
        padding: 15px;
    }

    .sidebar {
        width: 100%;
        height: auto;
        position: relative;
        text-align: center;
    }

    .sidebar a {
        display: inline-block;
        margin: 5px;
    }

    /* Adjust Sidebar for mobile */
    .sidebar {
        display: none;
    }
}

/* Table Styling */
.table-container {
    width: 100%;
    margin-top: 20px;
    padding: 15px;
    background-color: white;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

table {
    width: 100%;
    border-collapse: collapse;
    margin: 20px 0;
}

th, td {
    padding: 12px;
    text-align: center;
    border: 1px solid #ddd;
}

th {
    background-color: #f2f2f2;
    font-weight: bold;
    color: #333;
}

td {
    background-color: #ffffff;
    color: #555;
}

/* Row Hover Effect */
tbody tr:hover {
    background-color: #f7f7f7;
    cursor: pointer;
}

/* Alternating Row Colors */
tbody tr:nth-child(even) {
    background-color: #f9f9f9;
}

tbody tr:nth-child(odd) {
    background-color: #ffffff;
}

/* Responsive Design for Table */
@media (max-width: 900px) {
    table {
        font-size: 14px;
    }

    th, td {
        padding: 8px;
    }

    /* Adjust table width */
    .table-container {
        padding: 10px;
    }
}

/* Global Utility Styles */
button, .btn {
    background-color: #2c3e50;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s;
}

button:hover, .btn:hover {
    background-color: #34495e;
}
 

    </style>






     

    <!-- Main Content -->
    <div class="container">
      
        <h1>Highest Number of Jobs in SRI LANKA</h1>
        <h1>-----------------------------------</h1>

        <p>Sri Lanka’s job market is diverse, with the highest number of jobs concentrated in sectors such as manufacturing, retail, agriculture, and information technology. The manufacturing industry, including apparel and textiles, remains a major employer, contributing significantly to exports and providing thousands of job opportunities. The retail and wholesale trade sector also employs a large workforce, especially in urban areas, as consumer demand continues to grow. Additionally, agriculture and plantation industries, particularly tea, rubber, and coconut cultivation, play a crucial role in employment, especially in rural regions. In recent years, the IT and BPO (Business Process Outsourcing) sector has been expanding rapidly, creating numerous opportunities for software developers, data analysts, and customer service professionals. The healthcare and education sectors are also growing, with increased demand for medical staff, teachers, and administrative personnel. As Sri Lanka continues to develop, emerging industries like tourism, construction, and logistics further contribute to job creation, offering diverse employment opportunities across the country.</p>
         

        <h1>Tech Jobs</h1>
        <div class="section">
            <!-- Tech Jobs Chart -->
            <div class="chart-container">
                <h2>Number of people joining job feild</h2>
                <p>The job market in Sri Lanka spans a wide range of industries, including technology. This page showcases the demand for professionals in the tech sector, including roles like Java, Data Science, and more. The chart below highlights job openings for two years (2024 and 2025).</p>
                <canvas id="techBarChart"></canvas>
            </div>

            <!-- Salary Chart -->
            <div class="chart-container">
                <h2>Salary Amounts for Tech Jobs</h2>
                <p>The following chart displays the average salary for various tech jobs in Sri Lanka for the years 2024 and 2025.</p>
                <canvas id="salaryBarChart"></canvas>
            </div>

            <!-- Business Jobs Section -->
            <div class="business-jobs-section">
                     <h1>----------------------------------------------------------------------------------------------------------------</h1>
                    <h1>Business Jobs</h1>
                    
                    <h1></h1>
                    <p2>The demand for business professionals is steadily growing, with roles in marketing, finance, human resources, project management, and sales being in high demand. The following bar chart compares the number of people joining business roles in Sri Lanka for 2024 and 2025. It highlights key business areas that are projected to see a rise in opportunities.</p2>
                    <canvas id="businessBarChart"></canvas>
                </div>
            </div>

            <!-- Business Jobs Table -->
            <div class="table-container">
                
                <h2>Business Jobs Table</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Job Title</th>
                            <th>2024 - Number of People Joining</th>
                            <th>2025 - Number of People Joining</th>
                            <th>2024 - Average Salary (LKR)</th>
                            <th>2025 - Average Salary (LKR)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Marketing</td>
                            <td>400</td>
                            <td>450</td>
                            <td>LKR 90,000</td>
                            <td>LKR 95,000</td>
                        </tr>
                        <tr>
                            <td>Finance</td>
                            <td>350</td>
                            <td>400</td>
                            <td>LKR 100,000</td>
                            <td>LKR 105,000</td>
                        </tr>
                        <tr>
                            <td>Human Resources</td>
                            <td>300</td>
                            <td>350</td>
                            <td>LKR 85,000</td>
                            <td>LKR 90,000</td>
                        </tr>
                        <tr>
                            <td>Project Management</td>
                            <td>200</td>
                            <td>250</td>
                            <td>LKR 110,000</td>
                            <td>LKR 115,000</td>
                        </tr>
                        <tr>
                            <td>Sales</td>
                            <td>500</td>
                            <td>550</td>
                            <td>LKR 95,000</td>
                            <td>LKR 100,000</td>
                        </tr>
                    </tbody>
                </table> 
            </div>
                <h1>----------------------------------------------------------------------------------------------------------------</h1>
                <h2>Highest Number of Civil Engineering Jobs in Sri Lanka</h2>
                <p>The following chart displays the number of people joining civil engineering jobs in Sri Lanka for the years 2024 and 2025. It highlights key civil engineering specializations, such as Structural Engineering, Civil Construction, and more.</p>
                <canvas id="civilEngineeringBarChart"></canvas>
            </div>
        </div>
    </div>
        </div>
    </div>

    <script>
        // Tech Jobs Bar Chart Data for Two Years (2024 and 2025)
        const techBarChartData = {
            labels: ['Java', 'Data Science', 'Machine Learning', 'AWS', 'MERN Stack', 'Python'],
            datasets: [
                {
                    label: '2024 - Number of People Joining',
                    data: [500, 650, 700, 600, 550, 750],  // Number of people joining in each field
                    backgroundColor: 'rgba(255, 159, 64, 0.5)',
                    borderColor: 'rgba(255, 159, 64, 1)',
                    borderWidth: 1,
                    barThickness: 30,
                    categoryPercentage: 0.5,
                    datalabels: {
                        anchor: 'end',
                        align: 'top'
                    }
                },
                {
                    label: '2025 - Number of People Joining',
                    data: [550, 700, 750, 650, 600, 800],  // Number of people joining in each field for 2025
                    backgroundColor: 'rgba(153, 102, 255, 0.5)',
                    borderColor: 'rgba(153, 102, 255, 1)',
                    borderWidth: 1,
                    barThickness: 30,
                    categoryPercentage: 0.5,
                    datalabels: {
                        anchor: 'end',
                        align: 'top'
                    }
                }
            ]
        };

        // Salary Bar Chart Data for Two Years (2024 and 2025)
        const salaryBarChartData = {
            labels: ['Java', 'Data Science', 'Machine Learning', 'AWS', 'MERN Stack', 'Python'],
            datasets: [
                {
                    label: '2024 - Average Salary (LKR)',
                    data: [105000, 120000, 130000, 125000, 115000, 140000],  // Salary values for 2024
                    backgroundColor: 'rgba(75, 192, 192, 0.5)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 1,
                    barThickness: 30,
                    categoryPercentage: 0.5,
                    datalabels: {
                        anchor: 'end',
                        align: 'top'
                    }
                },
                {
                    label: '2025 - Average Salary (LKR)',
                    data: [110000, 125000, 135000, 130000, 120000, 145000],  // Salary values for 2025
                    backgroundColor: 'rgba(153, 102, 255, 0.5)',
                    borderColor: 'rgba(153, 102, 255, 1)',
                    borderWidth: 1,
                    barThickness: 30,
                    categoryPercentage: 0.5,
                    datalabels: {
                        anchor: 'end',
                        align: 'top'
                    }
                }
            ]
        };

        // Business Jobs Bar Chart Data for Two Years (2024 and 2025)
        const businessBarChartData = {
            labels: ['Marketing', 'Finance', 'Human Resources', 'Project Management', 'Sales'],
            datasets: [
                {
                    label: '2024 - Number of People Joining',
                    data: [400, 350, 300, 200, 500],  // Number of people joining in each business role for 2024
                    backgroundColor: 'rgba(54, 162, 235, 0.5)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1,
                    barThickness: 30,
                    categoryPercentage: 0.5,
                    datalabels: {
                        anchor: 'end',
                        align: 'top'
                    }
                },
                {
                    label: '2025 - Number of People Joining',
                    data: [450, 400, 350, 250, 550],  // Number of people joining in each business role for 2025
                    backgroundColor: 'rgba(255, 99, 132, 0.5)',
                    borderColor: 'rgba(255, 99, 132, 1)',
                    borderWidth: 1,
                    barThickness: 30,
                    categoryPercentage: 0.5,
                    datalabels: {
                        anchor: 'end',
                        align: 'top'
                    }
                }
            ]
        };

        // Bar Chart Configurations for Tech Jobs
        const techBarChartConfig = {
            type: 'bar',
            data: techBarChartData,
            options: {
                responsive: true,
                animation: {
                    duration: 1500, // Duration of the animation in milliseconds
                    easing: 'easeOutBounce', // Type of easing for the animation
                },
                scales: {
                    x: {
                        stacked: false,
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return value.toLocaleString();  // Displaying number of people
                            }
                        }
                    }
                },
                plugins: {
                    tooltip: {
                        callbacks: {
                            title: function(tooltipItem) {
                                return tooltipItem[0].label;
                            },
                            label: function(tooltipItem) {
                                const datasetIndex = tooltipItem.datasetIndex;
                                const value = tooltipItem.raw;
                                return 'People Joining: ' + value;
                            }
                        }
                    }
                }
            }
        };

        // Bar Chart Configurations for Salary
        const salaryBarChartConfig = {
            type: 'bar',
            data: salaryBarChartData,
            options: {
                responsive: true,
                animation: {
                    duration: 1500,
                    easing: 'easeOutBounce',
                },
                scales: {
                    x: {
                        stacked: false,
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'LKR ' + value.toLocaleString();
                            }
                        }
                    }
                }
            }
        };

        // Bar Chart Configurations for Business Jobs
        const businessBarChartConfig = {
            type: 'bar',
            data: businessBarChartData,
            options: {
                responsive: true,
                animation: {
                    duration: 1500,
                    easing: 'easeOutBounce',
                },
                scales: {
                    x: {
                        stacked: false,
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return value.toLocaleString();
                            }
                        }
                    }
                }
            }
        };

        // Civil Engineering Jobs Bar Chart Data for Two Years (2024 and 2025)
        const civilEngineeringBarChartData = {
            labels: ['Structural Engineering', 'Civil Construction', 'Geotechnical Engineering', 'Transportation Engineering', 'Environmental Engineering', 'Water Resources Engineering'],
            datasets: [
                {
                    label: '2024 - Number of People Joining',
                    data: [300, 250, 200, 180, 150, 120],  // Example data for the number of people joining in each field
                    backgroundColor: 'rgba(255, 159, 64, 0.5)',
                    borderColor: 'rgba(255, 159, 64, 1)',
                    borderWidth: 1,
                    barThickness: 30,
                    categoryPercentage: 0.5,
                    datalabels: {
                        anchor: 'end',
                        align: 'top'
                    }
                },
                {
                    label: '2025 - Number of People Joining',
                    data: [320, 270, 220, 200, 160, 130],  // Example data for the number of people joining in each field for 2025
                    backgroundColor: 'rgba(153, 102, 255, 0.5)',
                    borderColor: 'rgba(153, 102, 255, 1)',
                    borderWidth: 1,
                    barThickness: 30,
                    categoryPercentage: 0.5,
                    datalabels: {
                        anchor: 'end',
                        align: 'top'
                    }
                }
            ]
        };

        // Bar Chart Configurations for Civil Engineering Jobs
        const civilEngineeringBarChartConfig = {
            type: 'bar',
            data: civilEngineeringBarChartData,
            options: {
                responsive: true,
                animation: {
                    duration: 1500,
                    easing: 'easeOutBounce',
                },
                scales: {
                    x: {
                        stacked: false,
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return value.toLocaleString();
                            }
                        }
                    }
                }
            }
        };

         // Rendering the Tech Jobs Bar Chart
         new Chart(document.getElementById('techBarChart'), techBarChartConfig);

        // Rendering the Salary Bar Chart
        new Chart(document.getElementById('salaryBarChart'), salaryBarChartConfig);

        // Rendering the Civil Engineering Jobs Bar Chart
        new Chart(document.getElementById('civilEngineeringBarChart'), civilEngineeringBarChartConfig);

        // Rendering the Business Jobs Bar Chart
        new Chart(document.getElementById('businessBarChart'), businessBarChartConfig);
        
    </script>

    </section>

    @endsection