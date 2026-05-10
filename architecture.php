<?php 
require_once 'includes/auth.php';
require_once 'includes/db.php'; 
include 'includes/header.php'; 
?>

<script src="https://cdn.jsdelivr.net/npm/mermaid/dist/mermaid.min.js"></script>
<script>
    mermaid.initialize({ 
        startOnLoad: true, 
        theme: 'neutral',
        securityLevel: 'loose'
    });
</script>

<div class="pt-3 pb-2 mb-4 border-bottom">
    <h1 class="h2 text-primary"><i class="fa-solid fa-layer-group me-2"></i> System Architecture</h1>
    <p class="text-muted small">Comprehensive technical mapping of the Hospital Management System ecosystem.</p>
</div>

<div class="card shadow-sm border-0 mb-5">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold"><i class="fa-solid fa-diagram-project me-2 text-primary"></i> Live System Entity Map</h5>
        <span class="badge bg-success-subtle text-success border border-success-subtle">Interactive SVG</span>
    </div>
    <div class="card-body bg-light p-4 overflow-auto text-center">
        <div class="mermaid">
            erDiagram
                PATIENT ||--o{ APPOINTMENT : "books"
                PATIENT ||--o{ MEDICAL-RECORD : "has"
                PATIENT ||--o{ BILLING : "receives"
                STAFF ||--o{ APPOINTMENT : "attends"
                STAFF ||--o{ MEDICAL-RECORD : "writes"
                STAFF ||--o{ ROOM : "oversees"
                DEPARTMENT ||--o{ STAFF : "employs"
                ROOM ||--o{ APPOINTMENT : "hosts"
                PAYMENT ||--|| BILLING : "settles"

                PATIENT {
                    int Patient_ID PK
                    string Fname
                    string Lname
                    int Room_ID FK
                }
                STAFF {
                    int Doctor_ID PK
                    string Role
                    string Password
                    int Dept_ID FK
                }
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold"><i class="fa-solid fa-table me-2 text-primary"></i> Relational Schema Details</h5>
            </div>
            <div class="card-body">
                <div class="accordion accordion-flush" id="schemaAccordion">
                    
                    <div class="accordion-item border-bottom">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#sc-patient">
                                Table: Patient
                            </button>
                        </h2>
                        <div id="sc-patient" class="accordion-collapse collapse" data-bs-parent="#schemaAccordion">
                            <div class="accordion-body p-0">
                                <table class="table table-sm table-striped mb-0 small">
                                    <thead class="table-dark">
                                        <tr><th>Column</th><th>Type</th><th>Constraint</th></tr>
                                    </thead>
                                    <tbody>
                                        <tr><td>Patient_ID</td><td>INT</td><td>Primary Key</td></tr>
                                        <tr><td>Fname</td><td>VARCHAR(50)</td><td>NOT NULL</td></tr>
                                        <tr><td>Registration_Date</td><td>DATE</td><td>DEFAULT CURRENT_DATE</td></tr>
                                        <tr><td>Room_ID</td><td>INT</td><td>Foreign Key (Room)</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border-bottom">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#sc-staff">
                                Table: Staff (Doctor)
                            </button>
                        </h2>
                        <div id="sc-staff" class="accordion-collapse collapse" data-bs-parent="#schemaAccordion">
                            <div class="accordion-body p-0">
                                <table class="table table-sm table-striped mb-0 small">
                                    <thead class="table-dark">
                                        <tr><th>Column</th><th>Type</th><th>Constraint</th></tr>
                                    </thead>
                                    <tbody>
                                        <tr><td>Doctor_ID</td><td>INT</td><td>Primary Key</td></tr>
                                        <tr><td>Role</td><td>ENUM</td><td>('Doctor','Receptionist')</td></tr>
                                        <tr><td>Password</td><td>VARCHAR(255)</td><td>NOT NULL</td></tr>
                                        <tr><td>Department_ID</td><td>INT</td><td>Foreign Key (Dept)</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="mt-4 p-3 bg-primary bg-opacity-10 border-start border-primary border-4 rounded">
                    <p class="small mb-0 text-muted"><strong>Note:</strong> All tables are normalized to 3NF to eliminate redundancy and maintain high data integrity.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card shadow-sm border-0 mb-4 bg-primary text-white">
            <div class="card-body p-4 text-center">
                <h5 class="fw-bold"><i class="fa-solid fa-file-pdf me-2"></i>Blueprints</h5>
                <p class="small opacity-75">Planning phase documentation.</p>
                <div class="d-grid gap-2">
                    <a href="assets/docs/Project_ERD.pdf" target="_blank" class="btn btn-light btn-sm fw-bold">Full ERD (PDF)</a>
                    <a href="assets/docs/Project_Schema.pdf" target="_blank" class="btn btn-light btn-sm fw-bold">Schema (PDF)</a>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold"><i class="fa-solid fa-network-wired me-2 text-primary"></i> Network Integration</h6>
            </div>
            <div class="card-body text-center p-2">
                <img src="assets/img/packet_tracer_design.png" class="img-fluid rounded shadow-sm mb-2" alt="Network Design">
                <div class="text-start p-2">
                    <small class="text-muted d-block">Topology: <strong>Hierarchical Star</strong></small>
                    <small class="text-muted d-block">Server: <strong>Central DB Hub</strong></small>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>