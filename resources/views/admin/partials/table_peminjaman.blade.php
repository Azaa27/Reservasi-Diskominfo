<div id="tablePeminjaman" style="display: none;">
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover admin-table" id="dataTableLoans" width="100%"
            cellspacing="0">
            <thead>
                <tr>
                    <th>No Tiket</th>
                    <th>Nama Peminjam</th>
                    <th>Instansi</th>
                    <th>Status</th>
                    <th>Surat Peminjaman</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($loans as $loan)
                <tr>
                    <td>{{ $loan->nomor_pinjaman }}</td>
                    <td>{{ $loan->nama_peminjam }}</td>
                    <td>{{ $loan->instansi }}</td>
                    <td>
                        @if($loan->status == 'pending')
                        <span class="badge badge-warning">Pending</span>
                        @elseif($loan->status == 'approved')
                        <span class="badge badge-success">Approved</span>
                        @else
                        <span class="badge badge-danger">Rejected</span>
                        @endif
                    </td>
                    <td>
                        @if($loan->dokumen)
                        <a href="{{ asset('storage/' . $loan->dokumen) }}" target="_blank" class="btn-lihat-surat">
                            <i class="fas fa-file-pdf"></i>
                        </a>
                        @else
                        Tidak ada file
                        @endif
                    </td>
                    <td class="text-center">
                        <div class="btn-group">
                            <button type="button" class="btn btn-primary btn-sm dropdown-toggle" data-toggle="dropdown"
                                aria-haspopup="true" aria-expanded="false" style="background:#334eac;" data-boundary="body">
                                Aksi
                            </button>

                            <div class="dropdown-menu dropdown-menu-right">

                                <!-- Detail -->
                                <a class="dropdown-item btn-detail-loan" data-toggle="modal"
                                    data-target="#detailLoanModal"
                                    data-id="{{ $loan->id }}"
                                    data-ticket="{{ $loan->nomor_pinjaman }}"
                                    data-nama="{{ $loan->nama_peminjam }}"
                                    data-instansi="{{ $loan->instansi }}"
                                    data-email="{{ $loan->email }}"
                                    data-whatsapp="{{ $loan->whatsapp }}"
                                    data-item_name="{{ $loan->item_name }}"
                                    data-item_quantity="{{ $loan->item_quantity }}"
                                    data-keperluan="{{ $loan->keperluan }}"
                                    data-pinjam="{{ $loan->borrow_date }}"
                                    data-kembali="{{ $loan->return_date }}"
                                    data-dokumen="{{ $loan->dokumen }}"
                                    data-status="{{ $loan->status }}">
                                    <i class="fas fa-eye"></i> Detail
                                </a>

                                <!-- Edit -->
                                <a href="{{ route('admin.loans.edit', $loan->id) }}" class="dropdown-item">
                                    <i class="fas fa-edit"></i> Edit
                                </a>

                                @if($loan->status == 'pending')
                                <!-- Approve -->
                                <a href="#" class="dropdown-item btn-approve" data-id="{{ $loan->id }}">
                                    <i class="fas fa-paper-plane"></i> Approve
                                </a>

                                <!-- Reject -->
                                <a href="#" class="dropdown-item btn-reject" data-id="{{ $loan->id }}">
                                    <i class="fas fa-ban"></i> Reject
                                </a>
                                @endif

                                @if(in_array($loan->status, ['approved', 'rejected']))
                                <a href="{{ route('admin.loans.cetak-tiket', $loan->id) }}" target="_blank"
                                    class="dropdown-item">
                                    <i class="fas fa-ticket-alt"></i> Lihat Tiket
                                </a>
                                @endif

                            </div>
                        </div>

                        <!-- Hidden Approve Form -->
                        <form id="approve-form-{{ $loan->id }}" action="{{ route('admin.loans.approve', $loan->id) }}"
                            method="POST">
                            @csrf
                        </form>

                        <!-- Hidden Reject Form -->
                        <form id="reject-form-{{ $loan->id }}" action="{{ route('admin.loans.reject', $loan->id) }}"
                            method="POST">
                            @csrf
                            @method('PUT')
                        </form>
                    </td>

                    <script>
                        document.querySelectorAll('.btn-approve').forEach(btn => {
                            btn.addEventListener('click', function () {
                                document.getElementById('approve-form-' + this.dataset.id).submit();
                            });
                        });
                        document.querySelectorAll('.btn-reject').forEach(btn => {
                            btn.addEventListener('click', function () {
                                document.getElementById('reject-form-' + this.dataset.id).submit();
                            });
                        });

                    </script>

                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
