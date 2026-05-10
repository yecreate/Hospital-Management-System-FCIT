</main> </div>
</div>

<div style="height: 80px;"></div>

<footer class="fixed-bottom bg-white border-top py-2 shadow-lg">
    <div class="container-fluid px-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <span class="text-primary fw-bold small">CF229 | CF223</span>
                <span class="text-muted mx-2 small">|</span>
                <span class="text-muted small">Innovation University - FCIT - Level 2</span>
            </div>
            <div class="col-md-4 text-end">
                <button type="button" class="btn btn-primary btn-sm rounded-pill px-3 shadow" data-bs-toggle="modal" data-bs-target="#teamModal">
                    <i class="fa-solid fa-code me-2"></i>Meet the Developers
                </button>
            </div>
        </div>
    </div>
</footer>

<div class="modal fade" id="teamModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header border-0 bg-primary text-white p-4">
                <div class="d-flex align-items-center">
                    <img src="assets/img/innovation-university-Logo-448x142.png" alt="Innovation University" height="45" class="me-3 p-1 bg-white rounded shadow-sm">
                    <div>
                        <h5 class="modal-title mb-0 fw-bold">HMS Professional</h5>
                        <small class="opacity-75">CF229: DBMS | CF223: Computer Networks</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row">
                    <div class="col-md-7 border-end">
                        <h6 class="text-primary text-uppercase small fw-bold mb-3">Project Contributors</h6>
                        <div class="row g-3">
                            <?php 
                            $team = [
                                ["name" => "Youssef Sameh Ahmed Noby", "id" => "24030126", "email" => "youssef.ahmed.24030126@iu.edu.eg"],
                                ["name" => "Ahmed Hesham Ramadan Ismail", "id" => "24030005", "email" => "ahmed.ramadan.24030005@iu.edu.eg"],
                                ["name" => "Eyad Ayman Mohamed Talaat", "id" => "24030150", "email" => "eyad.mohamed.24030150@iu.edu.eg"],
                                ["name" => "Moatasem Mohamed Mostafa Saied", "id" => "24030055", "email" => "moatasem.mostafa.24030055@iu.edu.eg"],
                                ["name" => "Marwan Bahaa Mohammed Elsayed", "id" => "24030006", "email" => "marwan.mohammed.24030006@iu.edu.eg"],
                                ["name" => "Youssef Wael Atef Mohamed", "id" => "24030217", "email" => "youssef.atef.24030217@iu.edu.eg"]
                            ];
                            foreach($team as $member): ?>
                                <div class="col-12 border-bottom pb-2">
                                    <div class="fw-bold text-dark"><?php echo $member['name']; ?></div>
                                    <div class="d-flex justify-content-between small">
                                        <span class="text-muted">ID: <?php echo $member['id']; ?></span>
                                        <a href="mailto:<?php echo $member['email']; ?>" class="text-decoration-none text-primary">
                                            <i class="fa-solid fa-envelope me-1"></i>Contact
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="col-md-5 text-center bg-light rounded p-4">
                        <h6 class="text-primary text-uppercase small fw-bold mb-3">Project Repository</h6>
                        <div class="mb-3">
                            <i class="fa-brands fa-github fa-4x text-dark mb-2"></i>
                            <p class="small text-muted mb-3">Full source code available for review on GitHub.</p>
                            <a href="https://github.com/yecreate/Hospital-Management-System-FCIT" target="_blank" class="btn btn-dark btn-sm rounded-pill w-100">
                                View Repo <i class="fa-solid fa-external-link ms-1"></i>
                            </a>
                        </div>
                        <div class="mt-4">
                            <img src="assets/img/github_qr.png?v=<?php echo time(); ?>" alt="QR Code" class="img-fluid rounded border p-2 bg-white shadow-sm" style="max-width: 120px;">
                            <p class="x-small text-muted mt-2">Scan to access code via mobile</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-white border-0 py-3 text-center d-block">
                <p class="mb-0 text-muted x-small">Innovation University | Faculty of Computers and Information Technology | Spring 2026</p>
            </div>
        </div>
    </div>
</div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>