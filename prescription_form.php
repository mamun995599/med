<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medical Prescription Pad</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
            padding: 20px;
        }
        
        .prescription-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 30px;
            max-width: 900px;
            margin: 0 auto;
            position: relative;
        }
        
        .prescription-header {
            text-align: center;
            border-bottom: 2px solid #0d6efd;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        
        .prescription-header h1 {
            color: #0d6efd;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .prescription-header p {
            color: #6c757d;
            margin: 0;
        }
        
        .section-title {
            color: #495057;
            font-weight: 600;
            font-size: 1.1rem;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 1px solid #dee2e6;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .form-control, .form-select {
            border-radius: 8px;
            border: 1px solid #ced4da;
            padding: 10px 12px;
            transition: all 0.3s ease;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
        }
        
        .table-container {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }
        
        .dynamic-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 6px;
            overflow: hidden;
        }
        
        .dynamic-table th {
            background: #0d6efd;
            color: white;
            padding: 12px;
            font-weight: 500;
            text-align: left;
        }
        
        .dynamic-table td {
            padding: 10px 12px;
            border-bottom: 1px solid #dee2e6;
        }
        
        .dynamic-table tr:last-child td {
            border-bottom: none;
        }
        
        .dynamic-table input {
            width: 100%;
            border: 1px solid #ced4da;
            border-radius: 4px;
            padding: 6px 10px;
            font-size: 0.9rem;
        }
        
        .btn-add-row {
            background: #198754;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 6px;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        
        .btn-add-row:hover {
            background: #157347;
            transform: translateY(-1px);
        }
        
        .btn-remove-row {
            background: #dc3545;
            color: white;
            border: none;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.8rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-remove-row:hover {
            background: #c82333;
        }
        
        .vital-signs-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }
        
        .age-container {
            display: flex;
            gap: 10px;
        }
        
        .age-container .form-select {
            flex: 1;
        }
        
        .glucose-container {
            display: flex;
            gap: 15px;
            align-items: center;
        }
        
        .glucose-container > div {
            flex: 1;
        }
        
        @media print {
            body {
                background: white;
                padding: 0;
            }
            
            .prescription-container {
                box-shadow: none;
                padding: 20px;
            }
            
            .btn-add-row, .btn-remove-row {
                display: none;
            }
        }
        
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 100px;
            color: rgba(0, 0, 0, 0.05);
            font-weight: bold;
            pointer-events: none;
            z-index: 0;
        }
    </style>
</head>
<body>
    <div class="prescription-container">
        <div class="watermark">PRESCRIPTION</div>
        
        <div class="prescription-header">
            <h1><i class="bi bi-prescription2"></i> Medical Prescription</h1>
            <p>Dr. [Doctor's Name] | [Clinic/Hospital Name]</p>
        </div>
        
        <!-- Patient Information Section -->
        <section class="mb-4">
            <h2 class="section-title">
                <i class="bi bi-person-fill"></i> Patient Information
            </h2>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Name</label>
                    <input type="text" class="form-control" id="patientName" placeholder="Enter patient name">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Age</label>
                    <div class="age-container">
                        <select class="form-select" id="ageYears">
                            <option value="">Years</option>
                            <option value="0">0</option>
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
                            <option value="4">4</option>
                            <option value="5">5</option>
                            <option value="6">6</option>
                            <option value="7">7</option>
                            <option value="8">8</option>
                            <option value="9">9</option>
                            <option value="10">10</option>
                            <option value="11">11</option>
                                    <option value="12">12</option>
                                    <option value="13">13</option>
                                    <option value="14">14</option>
                                    <option value="15">15</option>
                                    <option value="16">16</option>
                                    <option value="17">17</option>
                                    <option value="18">18</option>
                                    <option value="19">19</option>
                                    <option value="20">20</option>
                                    <option value="21">21</option>
                                    <option value="22">22</option>
                                    <option value="23">23</option>
                                    <option value="24">24</option>
                                    <option value="25">25</option>
                                    <option value="26">26</option>
                                    <option value="27">27</option>
                                    <option value="28">28</option>
                                    <option value="29">29</option>
                                    <option value="30">30</option>
                                    <option value="31">31</option>
                                    <option value="32">32</option>
                                    <option value="33">33</option>
                                    <option value="34">34</option>
                                    <option value="35">35</option>
                                    <option value="36">36</option>
                                    <option value="37">37</option>
                                    <option value="38">38</option>
                                    <option value="39">39</option>
                                    <option value="40">40</option>
                                    <option value="41">41</option>
                                    <option value="42">42</option>
                                    <option value="43">43</option>
                                    <option value="44">44</option>
                                    <option value="45">45</option>
                                    <option value="46">46</option>
                                    <option value="47">47</option>
                                    <option value="48">48</option>
                                    <option value="49">49</option>
                                    <option value="50">50</option>
                                    <option value="51">51</option>
                                    <option value="52">52</option>
                                    <option value="53">53</option>
                                    <option value="54">54</option>
                                    <option value="55">55</option>
                                    <option value="56">56</option>
                                    <option value="57">57</option>
                                    <option value="58">58</option>
                                    <option value="59">59</option>
                                    <option value="60">60</option>
                                    <option value="61">61</option>
                                    <option value="62">62</option>
                                    <option value="63">63</option>
                                    <option value="64">64</option>
                                    <option value="65">65</option>
                                    <option value="66">66</option>
                                    <option value="67">67</option>
                                    <option value="68">68</option>
                                    <option value="69">69</option>
                                    <option value="70">70</option>
                                    <option value="71">71</option>
                                    <option value="72">72</option>
                                    <option value="73">73</option>
                                    <option value="74">74</option>
                                    <option value="75">75</option>
                                    <option value="76">76</option>
                                    <option value="77">77</option>
                                    <option value="78">78</option>
                                    <option value="79">79</option>
                                    <option value="80">80</option>
                                    <option value="81">81</option>
                                    <option value="82">82</option>
                                    <option value="83">83</option>
                                    <option value="84">84</option>
                                    <option value="85">85</option>
                                    <option value="86">86</option>
                                    <option value="87">87</option>
                                    <option value="88">88</option>
                                    <option value="89">89</option>
                                    <option value="90">90</option>
                                    <option value="91">91</option>
                                    <option value="92">92</option>
                                    <option value="93">93</option>
                                    <option value="94">94</option>
                                    <option value="95">95</option>
                                    <option value="96">96</option>
                                    <option value="97">97</option>
                                    <option value="98">98</option>
                                    <option value="99">99</option>
                                    <option value="100">100</option>
                                </select>
                                <select class="form-select" id="ageMonths">
                                    <option value="">Months</option>
                                    <option value="0">0</option>
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                    <option value="5">5</option>
                                    <option value="6">6</option>
                                    <option value="7">7</option>
                                    <option value="8">8</option>
                                    <option value="9">9</option>
                                    <option value="10">10</option>
                                    <option value="11">11</option>
                                </select>
                                <select class="form-select" id="ageDays">
                                    <option value="">Days</option>
                                    <option value="0">0</option>
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                    <option value="5">5</option>
                                    <option value="6">6</option>
                                    <option value="7">7</option>
                                    <option value="8">8</option>
                                    <option value="9">9</option>
                                    <option value="10">10</option>
                                    <option value="11">11</option>
                                    <option value="12">12</option>
                                    <option value="13">13</option>
                                    <option value="14">14</option>
                                    <option value="15">15</option>
                                    <option value="16">16</option>
                                    <option value="17">17</option>
                                    <option value="18">18</option>
                                    <option value="19">19</option>
                                    <option value="20">20</option>
                                    <option value="21">21</option>
                                    <option value="22">22</option>
                                    <option value="23">23</option>
                                    <option value="24">24</option>
                                    <option value="25">25</option>
                                    <option value="26">26</option>
                                    <option value="27">27</option>
                                    <option value="28">28</option>
                                    <option value="29">29</option>
                                    <option value="30">30</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Date</label>
                            <input type="date" class="form-control" id="prescriptionDate">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Weight (kg)</label>
                            <input type="number" class="form-control" id="weight" placeholder="Enter weight" step="0.1">
                        </div>
                    </div>
                    
                    <div class="vital-signs-grid mt-3">
                        <div>
                            <label class="form-label">Blood Pressure</label>
                            <input type="text" class="form-control" id="bloodPressure" placeholder="120/80 mmHg">
                        </div>
                        <div>
                            <label class="form-label">Body Temperature (°F)</label>
                            <input type="number" class="form-control" id="temperature" placeholder="98.6" step="0.1">
                        </div>
                        <div>
                            <label class="form-label">Body Pulse (bpm)</label>
                            <input type="number" class="form-control" id="pulse" placeholder="72">
                        </div>
                        <div>
                            <label class="form-label">SpO2 (%)</label>
                            <input type="number" class="form-control" id="spo2" placeholder="98" min="0" max="100">
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <label class="form-label">Blood Glucose</label>
                        <div class="glucose-container">
                            <div>
                                <label class="form-label text-muted small">Before Meal (mg/dL)</label>
                                <input type="number" class="form-control" id="glucoseBefore" placeholder="90">
                            </div>
                            <div>
                                <label class="form-label text-muted small">After Meal (mg/dL)</label>
                                <input type="number" class="form-control" id="glucoseAfter" placeholder="140">
                            </div>
                        </div>
                    </div>
                </section>
                
                <!-- Complaints Section -->
                <section class="mb-4">
                    <h2 class="section-title">
                        <i class="bi bi-chat-dots-fill"></i> Complaints
                    </h2>
                    <div class="table-container">
                        <table class="dynamic-table" id="complaintsTable">
                            <thead>
                                <tr>
                                    <th width="80%">Complaint</th>
                                    <th width="20%">Duration</th>
                                    <th width="5%">Action</th>
                                </tr>
                            </thead>
                            <tbody id="complaintsBody">
                                <tr>
                                    <td><input type="text" placeholder="Enter complaint"></td>
                                    <td><input type="text" placeholder="e.g., 2 days"></td>
                                    <td><button class="btn-remove-row" onclick="removeRow(this)"><i class="bi bi-trash"></i></button></td>
                                </tr>
                            </tbody>
                        </table>
                        <button class="btn-add-row mt-3" onclick="addComplaintRow()">
                            <i class="bi bi-plus-circle"></i> Add Complaint
                        </button>
                    </div>
                </section>
                
                <!-- Investigation Section -->
                <section class="mb-4">
                    <h2 class="section-title">
                        <i class="bi bi-search"></i> Investigations
                    </h2>
                    <div class="table-container">
                        <table class="dynamic-table" id="investigationTable">
                            <thead>
                                <tr>
                                    <th width="40%">Investigation</th>
                                    <th width="30%">Result</th>
                                    <th width="25%">Normal Range</th>
                                    <th width="5%">Action</th>
                                </tr>
                            </thead>
                            <tbody id="investigationBody">
                                <tr>
                                    <td><input type="text" placeholder="e.g., CBC"></td>
                                    <td><input type="text" placeholder="Enter result"></td>
                                    <td><input type="text" placeholder="e.g., 4.5-5.5"></td>
                                    <td><button class="btn-remove-row" onclick="removeRow(this)"><i class="bi bi-trash"></i></button></td>
                                </tr>
                            </tbody>
                        </table>
                        <button class="btn-add-row mt-3" onclick="addInvestigationRow()">
                            <i class="bi bi-plus-circle"></i> Add Investigation
                        </button>
                    </div>
                </section>
                
                <!-- Medication Section -->
                <section class="mb-4">
                    <h2 class="section-title">
                        <i class="bi bi-capsule"></i> Medication
                    </h2>
                    <div class="table-container">
                        <table class="dynamic-table" id="medicationTable">
                            <thead>
                                <tr>
                                    <th width="25%">Medicine Name</th>
                                    <th width="15%">Dosage</th>
                                    <th width="15%">Frequency</th>
                                    <th width="15%">Duration</th>
                                    <th width="25%">Instructions</th>
                                    <th width="5%">Action</th>
                                </tr>
                            </thead>
                            <tbody id="medicationBody">
                                <tr>
                                    <td><input type="text" placeholder="Enter medicine name"></td>
                                    <td><input type="text" placeholder="e.g., 500mg"></td>
                                    <td><input type="text" placeholder="e.g., TID"></td>
                                    <td><input type="text" placeholder="e.g., 7 days"></td>
                                    <td><input type="text" placeholder="e.g., After meals"></td>
                                    <td><button class="btn-remove-row" onclick="removeRow(this)"><i class="bi bi-trash"></i></button></td>
                                </tr>
                            </tbody>
                        </table>
                        <button class="btn-add-row mt-3" onclick="addMedicationRow()">
                            <i class="bi bi-plus-circle"></i> Add Medication
                        </button>
                    </div>
                </section>
                
                <!-- Action Buttons -->
                <div class="d-flex gap-3 justify-content-end mt-4">
                    <button class="btn btn-secondary" onclick="clearForm()">
                        <i class="bi bi-arrow-clockwise"></i> Clear Form
                    </button>
                    <button class="btn btn-primary" onclick="printPrescription()">
                        <i class="bi bi-printer"></i> Print Prescription
                    </button>
                </div>
            </div>
            
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
            <script>
                // Set current date as default
                document.getElementById('prescriptionDate').valueAsDate = new Date();
                
                // Add row functions
                function addComplaintRow() {
                    const tbody = document.getElementById('complaintsBody');
                    const newRow = document.createElement('tr');
                    newRow.innerHTML = `
                        <td><input type="text" placeholder="Enter complaint"></td>
                        <td><input type="text" placeholder="e.g., 2 days"></td>
                        <td><button class="btn-remove-row" onclick="removeRow(this)"><i class="bi bi-trash"></i></button></td>
                    `;
                    tbody.appendChild(newRow);
                }
                
                function addInvestigationRow() {
                    const tbody = document.getElementById('investigationBody');
                    const newRow = document.createElement('tr');
                    newRow.innerHTML = `
                        <td><input type="text" placeholder="e.g., CBC"></td>
                        <td><input type="text" placeholder="Enter result"></td>
                        <td><input type="text" placeholder="e.g., 4.5-5.5"></td>
                        <td><button class="btn-remove-row" onclick="removeRow(this)"><i class="bi bi-trash"></i></button></td>
                    `;
                    tbody.appendChild(newRow);
                }
                
                function addMedicationRow() {
                    const tbody = document.getElementById('medicationBody');
                    const newRow = document.createElement('tr');
                    newRow.innerHTML = `
                        <td><input type="text" placeholder="Enter medicine name"></td>
                        <td><input type="text" placeholder="e.g., 500mg"></td>
                        <td><input type="text" placeholder="e.g., TID"></td>
                        <td><input type="text" placeholder="e.g., 7 days"></td>
                        <td><input type="text" placeholder="e.g., After meals"></td>
                        <td><button class="btn-remove-row" onclick="removeRow(this)"><i class="bi bi-trash"></i></button></td>
                    `;
                    tbody.appendChild(newRow);
                }
                
                // Remove row function
                function removeRow(button) {
                    const row = button.closest('tr');
                    const tbody = row.parentNode;
                    if (tbody.children.length > 1) {
                        row.remove();
                    } else {
                        alert('At least one row must remain.');
                    }
                }
                
                // Clear form function
                function clearForm() {
                    if (confirm('Are you sure you want to clear all data?')) {
                        document.getElementById('patientName').value = '';
                        document.getElementById('ageYears').value = '';
                        document.getElementById('ageMonths').value = '';
                        document.getElementById('ageDays').value = '';
                        document.getElementById('weight').value = '';
                        document.getElementById('bloodPressure').value = '';
                        document.getElementById('temperature').value = '';
                        document.getElementById('pulse').value = '';
                        document.getElementById('spo2').value = '';
                        document.getElementById('glucoseBefore').value = '';
                        document.getElementById('glucoseAfter').value = '';
                        
                        // Clear all table inputs
                        const inputs = document.querySelectorAll('.dynamic-table input');
                        inputs.forEach(input => input.value = '');
                    }
                }
                
                // Print prescription function
                function printPrescription() {
                    window.print();
                }
                
                // Add enter key support for table inputs
                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter' && e.target.tagName === 'INPUT') {
                        const inputs = Array.from(document.querySelectorAll('.dynamic-table input'));
                        const currentIndex = inputs.indexOf(e.target);
                        if (currentIndex < inputs.length - 1) {
                            inputs[currentIndex + 1].focus();
                        }
                    }
                });
            </script>
        </body>
        </html>