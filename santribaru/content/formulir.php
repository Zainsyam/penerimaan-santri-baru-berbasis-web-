<?php

$orda = fetch($koneksi, 'orda', ['id_orda' => $santri['no_daftar']]);

$wilayah = [];
$q = mysqli_query($koneksi, "SELECT * FROM wilayah ORDER BY kode");
while ($w = mysqli_fetch_assoc($q)) $wilayah[] = $w;
?>
<script>
    const dataWilayah = <?php echo json_encode($wilayah); ?>;
</script>

<div class="app-title">
    <div>
        <h1><i class="fa fa-file"></i> Formulir</h1>
        <p>Selamat Datang <b><?= $santri['nama_santri'] ?></b>  Mohon Diisi Dengan Benar Yaaaa..</p>
    </div>
    <ul class="app-breadcrumb breadcrumb">
        <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
        <li class="breadcrumb-item"><a href=".">Dashboard</a></li>
        <li class="breadcrumb-item"><a>Data Formulir</a></li>
    </ul>
</div>

<div class="card author-box card-primary">

    <div class="card-body">

        <div class="author-box-details">
            <div class="row">
                <div class="col-12 col-sm-5 col-lg">
                    <div class="card">

                        <div class="card-header bg-se">
                            <ul class="nav nav-pills nav-fill" id="myTab3" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="data-akademik" data-toggle="tab" href="#dataakademik" role="tab" aria-controls="akademik" aria-selected="true">Akademik</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="data-diri" data-toggle="tab" href="#datadiri" role="tab" aria-controls="diri" aria-selected="false">Data Diri</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="data-ayah" data-toggle="tab" href="#dataayah" role="tab" aria-controls="ayah" aria-selected="false">Data Ayah</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="data-ibu" data-toggle="tab" href="#dataibu" role="tab" aria-controls="ibu" aria-selected="false">Data Ibu</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="data-wali" data-toggle="tab" href="#datawali" role="tab" aria-controls="wali" aria-selected="false">Data Wali</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="card-body">

                    <div class="tab-content" id="myTabContent2">

                        <!-- DATA AKADEMIK -->
                        <div class="tab-pane fade show active" id="dataakademik" role="tabpanel" aria-labelledby="data-akademik">
                            <form id="form-dataakademik">
                                <input type="hidden" value="<?= $santri['id_santri'] ?>" name="id_santri" class="form-control"="">
                                <div class="form-row">
                                    <div class="form-group col-md-12">
                                        <div class="text-info"><strong>Lembaga Formal</strong></div>
                                        <select class='form-control' name='lembaga_formall' required>
                                            <option value=''>Pilih Lembaga Formal</option>";
                                            <?php $query = mysqli_query($koneksi, 'select * from lembaga_formal');
                                            while ($lembaga_formal = mysqli_fetch_array($query)) { ?>
                                                <?php if ($santri['lembaga_formall'] == $lembaga_formal['nama_lembagaformal']) { ?>
                                                    <option value='<?= $lembaga_formal['nama_lembagaformal'] ?>' selected><?= $lembaga_formal['nama_lembagaformal'] ?> </option>
                                                <?php  } else { ?>
                                                    <option value='<?= $lembaga_formal['nama_lembagaformal'] ?>'><?= $lembaga_formal['nama_lembagaformal'] ?> </option>
                                                <?php } ?>
                                            <?php } ?>
                                        </select>
                                    </div>

                                    <div class="form-group col-md-12">
                                        <div class="text-info"><strong>Organisasi Daerah</strong></div>
                                        <select class="form-control" style="width: 100%" name="ordaa" id="ordaa" required>
                                            <option value=''>Pilih Organisasi Daerah</option>";
                                            <?php $query = mysqli_query($koneksi, 'select * from orda where status=1');
                                            while ($orda = mysqli_fetch_array($query)) { ?>
                                                <?php if ($santri['ordaa'] == $orda['kode']) { ?>
                                                    <option value='<?= $orda['kode'] ?>' selected><?= $orda['nama_orda'] ?> (<?= $orda['kode'] ?>)</option>
                                                <?php  } else { ?>
                                                    <option value='<?= $orda['kode'] ?>'><?= $orda['nama_orda'] ?> (<?= $orda['kode'] ?>)</option>
                                                <?php } ?>
                                            <?php } ?>
                                        </select>
                                    </div>


                                </div>

                                <div class="form-group">
                                    <div class="col-sm-12">
                                        <button type="submit" id="btnsimpan" name="submit" class="btn btn-primary">Simpan</button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <!-- DATA DIRI -->
                        <div class="tab-pane fade" id="datadiri" role="tabpanel" aria-labelledby="data-diri">
                            <form id="form-datadiri">
                                <input type="hidden" value="<?= $santri['id_santri'] ?>" name="id_santri" class="form-control"="">
                                <div class="form-row">
                                    <div class="form-group col-md-12">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">
                                                    <i class="text-info"><b>Nama Lengkap</b></i>
                                                </div>
                                            </div>
                                            <input class="form-control" type="text" name="nama_santri" value="<?= $santri['nama_santri'] ?>"=""
                                                pattern="[A-Za-z\s.,']+" title="Nama tidak boleh mengandung angka"
                                                oninput="this.value = this.value.replace(/[^a-zA-Z\s.,']/g, '')" required/>
                                        </div>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">
                                                    <i class="text-info"><b>NISN</b></i>
                                                </div>
                                            </div>
                                            <input class="form-control" onkeypress="return hanyaAngka(this);" maxlength="10" minlength="10" type="text" name="nisn" readonly="" value="<?= $santri['nisn'] ?>"="" required />
                                        </div>
                                    </div>


                                    <div class="form-group col-md-6">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text ">
                                                    <i class="text-info"><strong>NIK</strong></i>
                                                </div>
                                            </div>
                                            <input class="form-control" onkeypress="return hanyaAngka(this);" maxlength="16" minlength="16" type="text" name="nik" value="<?= $santri['nik'] ?>"="" required />
                                        </div>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text ">
                                                    <i class="text-info"><strong>Tempat Lahir</strong></i>
                                                </div>
                                            </div>
                                            <input class="form-control" type="text" name="tempat_lahir" value="<?= $santri['tempat_lahir'] ?>"="" required />
                                        </div>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text ">
                                                    <i class="text-info"><strong>Tanggal Lahir</strong></i>
                                                </div>
                                            </div>
                                            <input class="form-control" type="date" name="tgl_lahir" value="<?= $santri['tgl_lahir'] ?>"="" required />
                                        </div>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text ">
                                                    <i class="text-info"><strong>Anak Ke</strong></i>
                                                </div>
                                            </div>
                                            <input class="form-control" type="text" name="anak_ke" value="<?= $santri['anak_ke'] ?>"="" required onkeypress="return hanyaAngka(this);"/>
                                        </div>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text ">
                                                    <i class="text-info"><strong>Jml Saudara</strong></i>
                                                </div>
                                            </div>
                                            <input class="form-control" type="text" name="saudara" value="<?= $santri['saudara'] ?>"="" required onkeypress="return hanyaAngka(this);"/>
                                        </div>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">
                                                    <i class="text-info"><b>Provinsi</b></i>
                                                </div>
                                            </div>
                                            <select class="form-control" id="prov" name="prov" onchange="loadKabupaten()" required>
                                                <option value="">-- Pilih Provinsi --</option>
                                                <?php
                                                $provQuery = mysqli_query($koneksi, "SELECT * FROM wilayah WHERE kode NOT LIKE '%.%' ORDER BY nama");
                                                while ($p = mysqli_fetch_assoc($provQuery)) {
                                                    $sel = ($santri['prov'] == $p['nama']) ? 'selected' : '';
                                                    echo "<option data-kode='{$p['kode']}' value='{$p['nama']}' $sel>{$p['nama']}</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">
                                                    <i class="text-info"><b>Kabupaten</b></i>
                                                </div>
                                            </div>
                                            <select class="form-control" id="kab" name="kab" onchange="loadKecamatan()" required>
                                                <option value="">-- Pilih Kabupaten --</option>
                                            </select>


                                        </div>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">
                                                    <i class="text-info"><b>Kecamatan</b></i>
                                                </div>
                                            </div>
                                            <select class="form-control" id="kec" name="kec" onchange="loadDesa()" required>
                                                <option value="">-- Pilih Kecamatan --</option>
                                            </select>


                                        </div>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">
                                                    <i class="text-info"><b>Desa</b></i>
                                                </div>
                                            </div>
                                            <select class="form-control" id="desa" name="desa" required>
                                                <option value="">-- Pilih Desa --</option>
                                            </select>


                                        </div>
                                    </div>
                                    <div class="form-group col-md-12">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text ">
                                                    <i class="text-info"><strong>Nama Jalan / Dusun</strong></i>
                                                </div>
                                            </div>
                                            <input class="form-control" type="text" name="alamat_santri" value="<?= $santri['alamat_santri'] ?>"="" required />
                                        </div>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">
                                                    <i class="text-info"><b>No. KK</b></i>
                                                </div>
                                            </div>
                                            <input class="form-control" type="text" onkeypress="return hanyaAngka(this);" maxlength="16" minlength="16" name="no_kk" value="<?= $santri['no_kk'] ?>"="" required />
                                        </div>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">
                                                    <i class="text-info"><b>Nama Kepala Keluarga</b></i>
                                                </div>
                                            </div>
                                            <input class="form-control" type="text" name="kepala_keluarga" value="<?= $santri['kepala_keluarga'] ?>"="" required pattern="[A-Za-z\s.,']+" title="Nama tidak boleh mengandung angka"
                                                oninput="this.value = this.value.replace(/[^a-zA-Z\s.,']/g, '')" />
                                        </div>
                                    </div>
                                    <div class="form-group col-md-12">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">
                                                    <i class="text-info"><b>No Heandphone Aktif</b></i>
                                                </div>
                                            </div>
                                            <input class="form-control" onkeypress="return hanyaAngka(this);" maxlength="12" minlength="11" type="text" name="no_hp" value="<?= $santri['no_hp'] ?>"="" required />
                                        </div>
                                    </div>

                                </div>
                                <div class="form-group">
                                    <div class="col-sm-12">
                                        <button type="submit" id="btnsimpan" name="submit" class="btn btn-primary">Simpan</button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <!-- DATA AYAH -->
                        <div class="tab-pane fade" id="dataayah" role="tabpanel" aria-labelledby="data-ayah">
                            <form id="form-dataayah">
                                <input type="hidden" value="<?= $santri['id_santri'] ?>" name="id_santri" class="form-control"="">
                                <div class="form-row">


                                    <div class="form-group col-md-12">
                                        <div class="text-info"><strong>Status Ayah</strong></div>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" id="status_ayah" name="status_ayah" class="custom-control-input" value="Masih Hidup" <?php if ($santri['status_ayah'] == 'Masih Hidup') echo 'checked' ?> required>
                                            <label class="custom-control-label" for="status_ayah">Masih Hidup</label>
                                        </div>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" id="meninggal" name="status_ayah" class="custom-control-input" value="Sudah Meninggal" <?php if ($santri['status_ayah'] == 'Sudah Meninggal') echo 'checked' ?> required>
                                            <label class="custom-control-label" for="meninggal">Sudah Meninggal</label>
                                        </div>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" id="tidak_diketahui" name="status_ayah" class="custom-control-input" value="Tidak Diketahui" <?php if ($santri['status_ayah'] == 'Tidak Diketahui') echo 'checked' ?> required>
                                            <label class="custom-control-label" for="tidak_diketahui">Tidak Diketahui</label>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-12">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">
                                                    <i class="text-info"><b>Nama</b></i>
                                                </div>
                                            </div>
                                            <input class="form-control" type="text" name="nama_ayah" value="<?= $santri['nama_ayah'] ?>"="" required
                                                pattern="[A-Za-z\s.,']+" title="Nama tidak boleh mengandung angka"
                                                oninput="this.value = this.value.replace(/[^a-zA-Z\s.,']/g, '')" />
                                        </div>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text ">
                                                    <i class="text-info"><strong>Tempat Lahir</strong></i>
                                                </div>
                                            </div>
                                            <input class="form-control" type="text" name="tempat_lahirayah" value="<?= $santri['tempat_lahirayah'] ?>"="" required
                                                pattern="[A-Za-z\s.,']+" title="Nama tidak boleh mengandung angka"
                                                oninput="this.value = this.value.replace(/[^a-zA-Z\s.,']/g, '')" />
                                        </div>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text ">
                                                    <i class="text-info"><strong>Tanggal Lahir</strong></i>
                                                </div>
                                            </div>
                                            <input class="form-control" type="date" name="tanggal_lahirayah" value="<?= $santri['tanggal_lahirayah'] ?>"="" required />
                                        </div>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text ">
                                                    <i class="text-info"><strong>NIK</strong></i>
                                                </div>
                                            </div>
                                            <input class="form-control" onkeypress="return hanyaAngka(this);" maxlength="16" minlength="16" type="text" name="nik_ayah" value="<?= $santri['nik_ayah'] ?>"="" required />
                                        </div>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">
                                                    <i class="text-info"><b>Pendidikan</b></i>
                                                </div>
                                            </div>
                                            <select class='form-control' name='pendidikan_ayah' required>
                                                <option value=''>Pilih Pendidikan</option>";
                                                <?php foreach ($pendidikan as $val) { ?>
                                                    <?php if ($santri['pendidikan_ayah'] == $val) { ?>
                                                        <option value='<?= $val ?>' selected><?= $val ?> </option>
                                                    <?php  } else { ?>
                                                        <option value='<?= $val ?>'><?= $val ?> </option>
                                                    <?php } ?>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-12">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">
                                                    <i class="text-info"><b>Pekerjaan</b></i>
                                                </div>
                                            </div>
                                            <select class='form-control' name='pekerjaan_ayah' required>
                                                <option value=''>Pilih Pekerjaan</option>";
                                                <?php foreach ($pekerjaan as $val) { ?>
                                                    <?php if ($santri['pekerjaan_ayah'] == $val) { ?>
                                                        <option value='<?= $val ?>' selected><?= $val ?> </option>
                                                    <?php  } else { ?>
                                                        <option value='<?= $val ?>'><?= $val ?> </option>
                                                    <?php } ?>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>



                                </div>
                                <div class="form-group">
                                    <div class="col-sm-12">
                                        <button type="submit" id="btnsimpan" name="submit" class="btn btn-primary">Simpan</button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <!-- DATA IBU -->
                        <div class="tab-pane fade" id="dataibu" role="tabpanel" aria-labelledby="data-ibu">
                            <form id="form-dataibu">
                                <input type="hidden" value="<?= $santri['id_santri'] ?>" name="id_santri" class="form-control"="">
                                <div class="form-row">


                                    <div class="form-group col-md-12">
                                        <div class="text-info"><strong>Status ibu</strong></div>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" id="status_ibu" name="status_ibu" class="custom-control-input" value="Masih Hidup" <?php if ($santri['status_ibu'] == 'Masih Hidup') echo 'checked' ?> required>
                                            <label class="custom-control-label" for="status_ibu">Masih Hidup</label>
                                        </div>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" id="meninggal_ibu" name="status_ibu" class="custom-control-input" value="Sudah Meninggal" <?php if ($santri['status_ibu'] == 'Sudah Meninggal') echo 'checked' ?> required>
                                            <label class="custom-control-label" for="meninggal_ibu">Sudah Meninggal</label>
                                        </div>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" id="tidak_diketahui_ibu" name="status_ibu" class="custom-control-input" value="Tidak Diketahui" <?php if ($santri['status_ibu'] == 'Tidak Diketahui') echo 'checked' ?> required>
                                            <label class="custom-control-label" for="tidak_diketahui_ibu">Tidak Diketahui</label>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-12">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">
                                                    <i class="text-info"><b>Nama</b></i>
                                                </div>
                                            </div>
                                            <input class="form-control" type="text" name="nama_ibu" value="<?= $santri['nama_ibu'] ?>"="" required
                                                pattern="[A-Za-z\s.,']+" title="Nama tidak boleh mengandung angka"
                                                oninput="this.value = this.value.replace(/[^a-zA-Z\s.,']/g, '')" />
                                        </div>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text ">
                                                    <i class="text-info"><strong>Tempat Lahir</strong></i>
                                                </div>
                                            </div>
                                            <input class="form-control" type="text" name="tempat_lahiribu" value="<?= $santri['tempat_lahiribu'] ?>"="" required
                                                pattern="[A-Za-z\s.,']+" title="Nama tidak boleh mengandung angka"
                                                oninput="this.value = this.value.replace(/[^a-zA-Z\s.,']/g, '')" />
                                        </div>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text ">
                                                    <i class="text-info"><strong>Tanggal Lahir</strong></i>
                                                </div>
                                            </div>
                                            <input class="form-control" type="date" name="tanggal_lahiribu" value="<?= $santri['tanggal_lahiribu'] ?>"="" required />
                                        </div>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text ">
                                                    <i class="text-info"><strong>NIK</strong></i>
                                                </div>
                                            </div>
                                            <input class="form-control" onkeypress="return hanyaAngka(this);" maxlength="16" minlength="16" type="text" name="nik_ibu" value="<?= $santri['nik_ibu'] ?>"="" required />
                                        </div>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">
                                                    <i class="text-info"><b>Pendidikan</b></i>
                                                </div>
                                            </div>
                                            <select class='form-control' name='pendidikan_ibu' required>
                                                <option value=''>Pilih Pendidikan</option>";
                                                <?php foreach ($pendidikan as $val) { ?>
                                                    <?php if ($santri['pendidikan_ibu'] == $val) { ?>
                                                        <option value='<?= $val ?>' selected><?= $val ?> </option>
                                                    <?php  } else { ?>
                                                        <option value='<?= $val ?>'><?= $val ?> </option>
                                                    <?php } ?>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-12">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">
                                                    <i class="text-info"><b>Pekerjaan</b></i>
                                                </div>
                                            </div>
                                            <select class='form-control' name='pekerjaan_ibu' required>
                                                <option value=''>Pilih Pekerjaan</option>";
                                                <?php foreach ($pekerjaan as $val) { ?>
                                                    <?php if ($santri['pekerjaan_ibu'] == $val) { ?>
                                                        <option value='<?= $val ?>' selected><?= $val ?> </option>
                                                    <?php  } else { ?>
                                                        <option value='<?= $val ?>'><?= $val ?> </option>
                                                    <?php } ?>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>






                                </div>
                                <div class="form-group">
                                    <div class="col-sm-12">
                                        <button type="submit" id="btnsimpan" name="submit" class="btn btn-primary">Simpan</button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <!-- DATA WALI -->
                        <div class="tab-pane fade" id="datawali" role="tabpanel" aria-labelledby="data-wali">
                            <form id="form-datawali">
                                <input type="hidden" value="<?= $santri['id_santri'] ?>" name="id_santri" class="form-control"="">
                                <div class="form-row">
                                    <div class="form-group col-md-12">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">
                                                    <i class="text-info"><b>Nama</b></i>
                                                </div>
                                            </div>
                                            <input class="form-control" type="text" name="nama_wali" value="<?= $santri['nama_wali'] ?>"
                                                pattern="[A-Za-z\s.,']+" title="Nama tidak boleh mengandung angka"
                                                oninput="this.value = this.value.replace(/[^a-zA-Z\s.,']/g, '')" required=""/>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text ">
                                                    <i class="text-info"><strong>Tempat Lahir</strong></i>
                                                </div>
                                            </div>
                                            <input class="form-control" type="text" name="tempat_lahirwali" value="<?= $santri['tempat_lahirwali'] ?>"
                                                pattern="[A-Za-z\s.,']+" title="Nama tidak boleh mengandung angka"
                                                oninput="this.value = this.value.replace(/[^a-zA-Z\s.,']/g, '')" required=""/>
                                        </div>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text ">
                                                    <i class="text-info"><strong>Tanggal Lahir</strong></i>
                                                </div>
                                            </div>
                                            <input class="form-control" type="date" name="tanggal_lahirwali" value="<?= $santri['tanggal_lahirwali'] ?>" required=""/>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text ">
                                                    <i class="text-info"><strong>NIK</strong></i>
                                                </div>
                                            </div>
                                            <input class="form-control" onkeypress="return hanyaAngka(this);" maxlength="16" minlength="16" type="text" name="nik_wali" value="<?= $santri['nik_wali'] ?>" required=""/>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">
                                                    <i class="text-info"><b>Hubungan Wali</b></i>
                                                </div>
                                            </div>
                                            <select class='form-control' name='hubungan_wali' required>
                                                <option value=''>Pilih Hubungan</option>";
                                                <?php foreach ($hubwali as $val) { ?>
                                                    <?php if ($santri['hubungan_wali'] == $val) { ?>
                                                        <option value='<?= $val ?>' selected><?= $val ?> </option>
                                                    <?php  } else { ?>
                                                        <option value='<?= $val ?>'><?= $val ?> </option>
                                                    <?php } ?>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-12">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">
                                                    <i class="text-info"><b>No Hp</b></i>
                                                </div>
                                            </div>
                                            <input class="form-control" onkeypress="return hanyaAngka(this);" maxlength="12" minlength="10" type="text" name="no_hp_wali" value="<?= $santri['no_hp_wali'] ?>" required=""/>
                                        </div>
                                    </div>



                                </div>
                                <div class="form-group">
                                    <div class="col-sm-12">
                                        <button type="submit" id="btnsimpan" name="submit" class="btn btn-primary">Simpan</button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="tab-pane fade" id="datadokumen" role="tabpanel" aria-labelledby="data-dokumen">
                            <form id="form-berkas">
                                <input type="hidden" value="<?= $santri['id_santri'] ?>" name="id_santri" class="form-control"="">
                                <div class="card" id="berkas-card">
                                    <div class="card-body">
                                        <div class="form-group row align-items-center">
                                            <label class="form-control-label col-sm-3 text-md-right">Kartu Keluarga</label>
                                            <div class="col-sm-6 col-md-9">

                                                <div class="custom-file">
                                                    <input type="file" name="file_kk" class="custom-file-input" id="site-kk" required>
                                                    <label class="custom-file-label">Choose File</label>
                                                </div>
                                                <div class="form-text text-muted">File bisa berupa gambar atau pdf</div>
                                            </div>
                                        </div>
                                        <div class="form-group row align-items-center">
                                            <label class="form-control-label col-sm-3 text-md-right">Preview</label>
                                            <div class="col-sm-6 col-md-6">
                                                <?php if ($santri['file_kk'] == null) { ?>
                                                    <a class="btn btn-sm btn-warning"><i class="fa fa-eye    "></i>Belum Upload</a>
                                                <?php } else { ?>
                                                    <a title="" data-original-title="Cetak Surat" href="../<?= $santri['file_kk'] ?>"" class=" btn btn-sm btn-info"><i class="fa fa-eye    "></i>Lihat File</a>

                                                <?php } ?>

                                            </div>
                                        </div>


                                        <div class="form-group row align-items-center">
                                            <label class="form-control-label col-sm-3 text-md-right">Ijazah</label>
                                            <div class="col-sm-6 col-md-9">

                                                <div class="custom-file">
                                                    <input type="file" name="file_ijazah" class="custom-file-input" id="site-ijazah">
                                                    <label class="custom-file-label">Choose File</label>
                                                </div>
                                                <div class="form-text text-muted">File bisa berupa gambar atau pdf</div>
                                            </div>
                                        </div>
                                        <div class="form-group row align-items-center">
                                            <label class="form-control-label col-sm-3 text-md-right">Preview</label>
                                            <div class="col-sm-6 col-md-6">
                                                <?php if ($santri['file_ijazah'] == null) { ?>
                                                    <a class="btn btn-sm btn-warning"><i class="fa fa-eye    "></i>Belum Upload</a>
                                                <?php } else { ?>
                                                    <a title="" data-original-title="Cetak Surat" href="../<?= $santri['file_ijazah'] ?>"" class=" btn btn-sm btn-info"><i class="fa fa-eye    "></i>Lihat File</a>
                                                <?php } ?>

                                            </div>
                                        </div>


                                    </div>
                                    <div class="card-footer bg-whitesmoke text-md-right">
                                        <button type="submit" class="btn btn-primary" id="save-btn">Save Changes</button>
                                        <button class="btn btn-secondary" type="button">Reset</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
</div>
</div>

<script>
    // Simpan posisi scroll sebelum reload
    window.addEventListener("beforeunload", function() {
        sessionStorage.setItem("scrollPos", window.scrollY);
    });

    // Scroll ke posisi semula setelah reload
    window.addEventListener("load", function() {
        let scrollPos = sessionStorage.getItem("scrollPos");
        if (scrollPos !== null) {
            window.scrollTo(0, scrollPos);
            sessionStorage.removeItem("scrollPos");
        }
    });
</script>
<script>
    // Fungsi filter anak berdasarkan kode parent & level
    function filterWilayah(parentKode, level) {
        return dataWilayah.filter(w => w.kode.startsWith(parentKode + '.') && w.kode.split('.').length === level);
    }

    // Ambil elemen
    const prov = document.getElementById('prov');
    const kab = document.getElementById('kab');
    const kec = document.getElementById('kec');
    const des = document.getElementById('desa');

    // Reset dropdown
    function resetDropdown(el, text) {
        el.innerHTML = `<option value="">-- Pilih ${text} --</option>`;
    }

    // Load Kabupaten
    function loadKabupaten(selectedNama = '') {
        resetDropdown(kab, "Kabupaten");
        resetDropdown(kec, "Kecamatan");
        resetDropdown(des, "Desa");

        let kodeProv = prov.options[prov.selectedIndex]?.dataset.kode;
        if (!kodeProv) return;

        filterWilayah(kodeProv, 2).forEach(k => {
            let sel = (selectedNama === k.nama) ? 'selected' : '';
            kab.innerHTML += `<option data-kode="${k.kode}" value="${k.nama}" ${sel}>${k.nama}</option>`;
        });

        if (selectedNama) loadKecamatan('<?php echo $santri['kec']; ?>');
    }

    // Load Kecamatan
    function loadKecamatan(selectedNama = '') {
        resetDropdown(kec, "Kecamatan");
        resetDropdown(des, "Desa");

        let kodeKab = kab.options[kab.selectedIndex]?.dataset.kode;
        if (!kodeKab) return;

        filterWilayah(kodeKab, 3).forEach(k => {
            let sel = (selectedNama === k.nama) ? 'selected' : '';
            kec.innerHTML += `<option data-kode="${k.kode}" value="${k.nama}" ${sel}>${k.nama}</option>`;
        });

        if (selectedNama) loadDesa('<?php echo $santri['desa']; ?>');
    }

    // Load Desa
    function loadDesa(selectedNama = '') {
        resetDropdown(des, "Desa");

        let kodeKec = kec.options[kec.selectedIndex]?.dataset.kode;
        if (!kodeKec) return;

        filterWilayah(kodeKec, 4).forEach(k => {
            let sel = (selectedNama === k.nama) ? 'selected' : '';
            des.innerHTML += `<option data-kode="${k.kode}" value="${k.nama}" ${sel}>${k.nama}</option>`;
        });
    }

    // ✅ Auto Load Saat Edit Data
    window.onload = function() {
        if ('<?php echo $santri['kab']; ?>') {
            loadKabupaten('<?php echo $santri['kab']; ?>');
        }
        if ('<?php echo $santri['kec']; ?>') {
            loadKecamatan('<?php echo $santri['kec']; ?>');
        }
        if ('<?php echo $santri['desa']; ?>') {
            loadDesa('<?php echo $santri['desa']; ?>');
        }
    };
</script>


<script>
    $(document).ready(function() {
        $('#form-datadiri').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'POST',
                url: 'content/crud.php?pg=simpandaftar',
                data: $(this).serialize(),
                beforeSend: function() {
                    $('#btnsimpan').prop('disabled', true);
                },
                success: function(data) {
                    $('#btnsimpan').prop('disabled', false);
                    swal({
                        title: 'Sukses !!',
                        text: 'Data santri <?= $santri['nama_santri'] ?>  Berhasil disimpan',
                        type: 'success',
                    });
                    // setTimeout(function() {
                    //     window.location.reload();
                    // }, 1000);
                }
            });
            return false;
        });
    });
</script>

<!-- simpan ayah -->
<script>
    $(document).ready(function() {
        $('#form-dataayah').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'POST',
                url: 'content/crud.php?pg=dataayah',
                data: $(this).serialize(),
                beforeSend: function() {
                    $('#btnsimpan').prop('disabled', true);
                },
                success: function(data) {
                    $('#btnsimpan').prop('disabled', false);
                    swal({
                        title: 'Sukses !!',
                        text: 'Data Ayah  <?= $santri['nama_santri'] ?>  Berhasil disimpan',
                        type: 'success',
                    });
                    // setTimeout(function() {
                    //     window.location.reload();
                    // }, 1000);
                }
            });
            return false;
        });
    });
</script>
<script>
    function hanyaAngka(evt) {
        var charCode = (evt.which) ? evt.which : event.keyCode
        if (charCode > 31 && (charCode < 48 || charCode > 57))

            return false;
        return true;
    }
</script>

<!-- simpan akademik -->
<script>
    $(document).ready(function() {
        $('#form-dataakademik').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'POST',
                url: 'content/crud.php?pg=dataakademik',
                data: $(this).serialize(),
                beforeSend: function() {
                    $('#btnsimpan').prop('disabled', true);
                },
                success: function(data) {
                    $('#btnsimpan').prop('disabled', false);
                    swal({
                        title: 'Sukses !!',
                        text: 'Data Akademik  <?= $santri['nama_santri'] ?>  Berhasil disimpan',
                        type: 'success',
                    });
                    // setTimeout(function() {
                    //     window.location.reload();
                    // }, 1000);
                }
            });
            return false;
        });
    });
</script>

<script>
    function hanyaAngka(evt) {
        var charCode = (evt.which) ? evt.which : event.keyCode
        if (charCode > 31 && (charCode < 48 || charCode > 57))

            return false;
        return true;
    }
</script>

<!-- simpan ibu -->
<script>
    $(document).ready(function() {
        $('#form-dataibu').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'POST',
                url: 'content/crud.php?pg=dataibu',
                data: $(this).serialize(),
                beforeSend: function() {
                    $('#btnsimpan').prop('disabled', true);
                },
                success: function(data) {
                    $('#btnsimpan').prop('disabled', false);
                    swal({
                        title: 'Sukses !!',
                        text: 'Data Ibu  <?= $santri['nama_santri'] ?>  Berhasil disimpan',
                        type: 'success',
                    });
                    // setTimeout(function() {
                    //     window.location.reload();
                    // }, 1000);
                }
            });
            return false;
        });
    });
</script>

<!-- simpan wali -->
<script>
    $(document).ready(function() {
        $('#form-datawali').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'POST',
                url: 'content/crud.php?pg=datawali',
                data: $(this).serialize(),
                beforeSend: function() {
                    $('#btnsimpan').prop('disabled', true);
                },
                success: function(data) {
                    $('#btnsimpan').prop('disabled', false);
                    swal({
                        title: 'Terimakasih',
                        text: 'Data Wali dari  <?= $santri['nama_santri'] ?>  Berhasil disimpan',
                        type: 'success',
                    });
                    // setTimeout(function() {
                    //     window.location.reload();
                    // }, 1000);



                }
            });
            return false;
        });
    });
</script>

<script>
    function hanyaAngka(evt) {
        var charCode = (evt.which) ? evt.which : event.keyCode
        if (charCode > 31 && (charCode < 48 || charCode > 57))

            return false;
        return true;
    }
</script>

<!-- daerah santri -->
<script type="text/javascript">
    $(document).ready(function() {



        // ambil data kabupaten ketika data memilih provinsi
        $('body').on("change", "#form_prov", function() {
            var id = $(this).val();
            var data = "id=" + id + "&data=kabupaten";
            $.ajax({
                type: 'POST',
                url: "mod_santri/daerah_santri.php",
                data: data,
                success: function(hasil) {
                    $("#form_kab").html(hasil);

                }
            });
        });

        // ambil data kecamatan/kota ketika data memilih kabupaten
        $('body').on("change", "#form_kab", function() {
            var id = $(this).val();
            var data = "id=" + id + "&data=kecamatan";
            $.ajax({
                type: 'POST',
                url: "mod_santri/daerah_santri.php",
                data: data,
                success: function(hasil) {
                    $("#form_kec").html(hasil);

                }
            });
        });

        // ambil data desa ketika data memilih kecamatan/kota
        $('body').on("change", "#form_kec", function() {
            var id = $(this).val();
            var data = "id=" + id + "&data=desa";
            $.ajax({
                type: 'POST',
                url: "mod_santri/daerah_santri.php",
                data: data,
                success: function(hasil) {
                    $("#form_des").html(hasil);

                }
            });
        });


    });
</script>

<!-- STATUS WALI -->

<script>
    $("input[name=status_wali]").change(function() {
        var status_wali = $(this).val();

        if (status_wali == 'Lainnya') {
            $("input[name=nama_wali]").removeAttr("readonly");
        } else if (status_wali == 'Sama Dengan Ayah') {
            $("input[name=nama_wali]").val($("input[name=nama_ayah]").val());
        } else if (status_wali == 'Sama Dengan Ibu') {
            $("input[name=nama_wali]").val($("input[name=nama_ibu]").val());
        } else {
            $("input[name=nama_wali]").attr("readonly", true);
        }
    });

    $("input[name=status_wali]").change(function() {
        var status_wali = $(this).val();

        if (status_wali == 'Lainnya') {
            $("select[name=warga_wali]").removeAttr("readonly");
        } else if (status_wali == 'Sama Dengan Ayah') {
            $("select[name=warga_wali]").val($("select[name=warga_ayah]").val());
        } else if (status_wali == 'Sama Dengan Ibu') {
            $("select[name=warga_wali]").val($("select[name=warga_ibu]").val());
        } else {
            $("select[name=warga_wali]").attr("readonly", true);
        }
    });

    $("input[name=status_wali]").change(function() {
        var status_wali = $(this).val();

        if (status_wali == 'Lainnya') {
            $("input[name=nik_wali]").removeAttr("readonly");
        } else if (status_wali == 'Sama Dengan Ayah') {
            $("input[name=nik_wali]").val($("input[name=nik_ayah]").val());
        } else if (status_wali == 'Sama Dengan Ibu') {
            $("input[name=nik_wali]").val($("input[name=nik_ibu]").val());
        } else {
            $("input[name=nik_wali]").attr("readonly", true);
        }
    });

    $("input[name=status_wali]").change(function() {
        var status_wali = $(this).val();

        if (status_wali == 'Lainnya') {
            $("select[name=pendidikan_wali]").removeAttr("readonly");
        } else if (status_wali == 'Sama Dengan Ayah') {
            $("select[name=pendidikan_wali]").val($("select[name=pendidikan_ayah]").val());
        } else if (status_wali == 'Sama Dengan Ibu') {
            $("select[name=pendidikan_wali]").val($("select[name=pendidikan_ibu]").val());
        } else {
            $("select[name=pendidikan_wali]").attr("readonly", true);
        }
    });

    $("input[name=status_wali]").change(function() {
        var status_wali = $(this).val();

        if (status_wali == 'Lainnya') {
            $("select[name=pekerjaan_wali]").removeAttr("readonly");
        } else if (status_wali == 'Sama Dengan Ayah') {
            $("select[name=pekerjaan_wali]").val($("select[name=pekerjaan_ayah]").val());
        } else if (status_wali == 'Sama Dengan Ibu') {
            $("select[name=pekerjaan_wali]").val($("select[name=pekerjaan_ibu]").val());
        } else {
            $("select[name=pekerjaan_wali]").attr("readonly", true);
        }
    });

    $("input[name=status_wali]").change(function() {
        var status_wali = $(this).val();

        if (status_wali == 'Lainnya') {
            $("input[name=tempat_lahirwali]").removeAttr("readonly");
        } else if (status_wali == 'Sama Dengan Ayah') {
            $("input[name=tempat_lahirwali]").val($("input[name=tempat_lahirayah]").val());
        } else if (status_wali == 'Sama Dengan Ibu') {
            $("input[name=tempat_lahirwali]").val($("input[name=tempat_lahiribu]").val());
        } else {
            $("input[name=tempat_lahirwali]").attr("readonly", true);
        }
    });

    $("input[name=status_wali]").change(function() {
        var status_wali = $(this).val();

        if (status_wali == 'Lainnya') {
            $("input[name=tanggal_lahirwali]").removeAttr("readonly");
        } else if (status_wali == 'Sama Dengan Ayah') {
            $("input[name=tanggal_lahirwali]").val($("input[name=tanggal_lahirayah]").val());
        } else if (status_wali == 'Sama Dengan Ibu') {
            $("input[name=tanggal_lahirwali]").val($("input[name=tanggal_lahiribu]").val());
        } else {
            $("input[name=tanggal_lahirwali]").attr("readonly", true);
        }
    });

    $("input[name=status_wali]").change(function() {
        var status_wali = $(this).val();

        if (status_wali == 'Lainnya') {
            $("select[name=penghasilan_wali]").removeAttr("readonly");
        } else if (status_wali == 'Sama Dengan Ayah') {
            $("select[name=penghasilan_wali]").val($("select[name=penghasilan_ayah]").val());
        } else if (status_wali == 'Sama Dengan Ibu') {
            $("select[name=penghasilan_wali]").val($("select[name=penghasilan_ibu]").val());
        } else {
            $("select[name=penghasilan_wali]").attr("readonly", true);
        }
    });

    $("input[name=status_wali]").change(function() {
        var status_wali = $(this).val();

        if (status_wali == 'Lainnya') {
            $("input[name=no_hp_wali]").removeAttr("readonly");
        } else if (status_wali == 'Sama Dengan Ayah') {
            $("input[name=no_hp_wali]").val($("input[name=no_hp_ayah]").val());
        } else if (status_wali == 'Sama Dengan Ibu') {
            $("input[name=no_hp_wali]").val($("input[name=no_hp_ibu]").val());
        } else {
            $("input[name=no_hp_wali]").attr("readonly", true);
        }
    });

    $("input[name=status_wali]").change(function() {
        var status_wali = $(this).val();

        if (status_wali == 'Lainnya') {
            $("input[name=prov_wali]").removeAttr("readonly");
        } else if (status_wali == 'Sama Dengan Ayah') {
            $("input[name=prov_wali]").val($("input[name=prov_ayah]").val());
        } else if (status_wali == 'Sama Dengan Ibu') {
            $("input[name=prov_wali]").val($("input[name=prov_ibu]").val());
        } else {
            $("input[name=prov_wali]").attr("readonly", true);
        }
    });

    $("input[name=status_wali]").change(function() {
        var status_wali = $(this).val();

        if (status_wali == 'Lainnya') {
            $("input[name=kab_wali]").removeAttr("readonly");
        } else if (status_wali == 'Sama Dengan Ayah') {
            $("input[name=kab_wali]").val($("input[name=kab_ayah]").val());
        } else if (status_wali == 'Sama Dengan Ibu') {
            $("input[name=kab_wali]").val($("input[name=kab_ibu]").val());
        } else {
            $("input[name=kab_wali]").attr("readonly", true);
        }
    });

    $("input[name=status_wali]").change(function() {
        var status_wali = $(this).val();

        if (status_wali == 'Lainnya') {
            $("input[name=kec_wali]").removeAttr("readonly");
        } else if (status_wali == 'Sama Dengan Ayah') {
            $("input[name=kec_wali]").val($("input[name=kec_ayah]").val());
        } else if (status_wali == 'Sama Dengan Ibu') {
            $("input[name=kec_wali]").val($("input[name=kec_ibu]").val());
        } else {
            $("input[name=kec_wali]").attr("readonly", true);
        }
    });

    $("input[name=status_wali]").change(function() {
        var status_wali = $(this).val();

        if (status_wali == 'Lainnya') {
            $("input[name=desa_wali]").removeAttr("readonly");
        } else if (status_wali == 'Sama Dengan Ayah') {
            $("input[name=desa_wali]").val($("input[name=desa_ayah]").val());
        } else if (status_wali == 'Sama Dengan Ibu') {
            $("input[name=desa_wali]").val($("input[name=desa_ibu]").val());
        } else {
            $("input[name=desa_wali]").attr("readonly", true);
        }
    });

    $("input[name=status_wali]").change(function() {
        var status_wali = $(this).val();

        if (status_wali == 'Lainnya') {
            $("input[name=alamat_wali]").removeAttr("readonly");
        } else if (status_wali == 'Sama Dengan Ayah') {
            $("input[name=alamat_wali]").val($("input[name=alamat_ayah]").val());
        } else if (status_wali == 'Sama Dengan Ibu') {
            $("input[name=alamat_wali]").val($("input[name=alamat_ibu]").val());
        } else {
            $("input[name=alamat_wali]").attr("readonly", true);
        }
    });

    $("input[name=status_wali]").change(function() {
        var status_wali = $(this).val();

        if (status_wali == 'Lainnya') {
            $("input[name=kodepos_wali]").removeAttr("readonly");
        } else if (status_wali == 'Sama Dengan Ayah') {
            $("input[name=kodepos_wali]").val($("input[name=kodepos_ayah]").val());
        } else if (status_wali == 'Sama Dengan Ibu') {
            $("input[name=kodepos_wali]").val($("input[name=kodepos_ibu]").val());
        } else {
            $("input[name=kodepos_wali]").attr("readonly", true);
        }
    });
</script>

<script>
    $('.custom-file-input').on('change', function() {
        let fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').addClass("selected").html(fileName);
    });
    $('#form-berkas').on('submit', function(e) {
        e.preventDefault();
        $.ajax({
            type: 'post',
            url: 'content/crud.php?pg=ubah',
            data: new FormData(this),
            processData: false,
            contentType: false,
            cache: false,
            beforeSend: function() {
                $('form button').on("click", function(e) {
                    e.preventDefault();
                });
            },
            success: function(data) {

                swal({
                    title: 'Berhasil',
                    text: 'Data Berhasil di Ubah',
                    type: 'success',
                    buttons: true,
                });
                setTimeout(function() {
                    window.location.reload();
                }, 2000);


            }
        });
    });
</script>