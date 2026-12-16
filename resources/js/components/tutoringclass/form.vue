<template>
  <div>
    <div class="row">
      <div class="col-md-8 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">
            <h4 class="card-title">{{ isEdit ? "Sửa lớp gia sư" : "Thêm lớp gia sư" }}</h4>
            <div class="form-group">
              <label>Mã lớp</label>
              <vs-input class="w-100" v-model="objData.code" placeholder="HM-0132" />
            </div>
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label>Lớp</label>
                  <select class="form-control" v-model="objData.grade_id" @change="onGradeChange">
                    <option value="">Chọn lớp</option>
                    <option v-for="grade in gradeOptions" :key="grade.id" :value="String(grade.id)">{{ grade.name }}</option>
                  </select>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label>Môn học</label>
                  <select class="form-control" v-model="objData.subject_id" :disabled="!objData.grade_id">
                    <option value="">Chọn môn học</option>
                    <option v-for="subject in subjectOptions" :key="subject.id" :value="String(subject.id)">{{ subject.name }}</option>
                  </select>
                </div>
              </div>
            </div>
            <p v-if="grades.length === 0" class="text-muted">Chưa có lớp. Hãy tạo lớp và môn học trong menu Lớp gia sư trước.</p>
            <div class="form-group">
              <label class="d-block">
                <input type="checkbox" :checked="Number(objData.is_online) === 1" @change="onOnlineChange" />
                Lớp học online (không chọn tỉnh, xã)
              </label>
            </div>
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label>Tỉnh / thành</label>
                  <select class="form-control" v-model="objData.province_code" @change="onProvinceChange" :disabled="Number(objData.is_online) === 1">
                    <option value="">Chọn tỉnh, thành</option>
                    <option v-for="province in provinces" :key="province.code" :value="province.code">{{ province.full_name }}</option>
                  </select>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label>Xã / phường</label>
                  <select class="form-control" v-model="objData.ward_code" :disabled="Number(objData.is_online) === 1 || !objData.province_code">
                    <option value="">{{ objData.province_code ? "Chọn xã, phường" : "Chọn tỉnh trước" }}</option>
                    <option v-for="ward in wards" :key="ward.code" :value="ward.code">{{ ward.name }}</option>
                  </select>
                </div>
              </div>
            </div>
            <div class="form-group">
              <label>Địa chỉ</label>
              <vs-input class="w-100" v-model="objData.address" placeholder="Số nhà, đường, xã, tỉnh" />
            </div>
            <div class="form-group">
              <label>Thời gian học</label>
              <vs-input class="w-100" v-model="objData.schedule" placeholder="T2 – T4 – T6 · 19:00–21:00" />
            </div>
            <div class="form-group">
              <label>Link Zalo nhận lớp</label>
              <vs-input class="w-100" v-model="objData.zalo_url" placeholder="Để trống sẽ mở Zalo theo số hotline" />
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-4 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">
            <div class="form-group">
              <label>Học phí / buổi (đ)</label>
              <vs-input class="w-100" type="number" v-model="objData.fee" />
            </div>
            <div class="form-group">
              <label>Phí nhận lớp (%)</label>
              <vs-input class="w-100" type="number" v-model="objData.commission" />
            </div>
            <div class="form-group">
              <label>Yêu cầu</label>
              <div>
                <label class="d-block mb-2">
                  <input type="radio" value="GV" v-model="objData.tutor_type" /> Giáo viên
                </label>
                <label class="d-block">
                  <input type="radio" value="SV" v-model="objData.tutor_type" /> Sinh viên
                </label>
              </div>
            </div>
            <div class="form-group">
              <label>Trạng thái</label>
              <vs-select v-model="objData.status">
                <vs-select-item value="1" text="Hiện" />
                <vs-select-item value="0" text="Ẩn" />
              </vs-select>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="row fixxed">
      <div class="col-12">
        <div class="saveButton">
          <vs-button color="primary" @click="save">{{ isEdit ? "Lưu" : "Thêm mới" }}</vs-button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { mapActions } from "vuex";

function emptyClass() {
  return {
    id: "",
    code: "",
    grade_id: "",
    subject_id: "",
    province_code: "",
    ward_code: "",
    is_online: 0,
    address: "",
    schedule: "",
    fee: "",
    tutor_type: "GV",
    commission: 35,
    zalo_url: "",
    status: "1",
  };
}

export default {
  name: "tutoring-class-form",
  data() {
    return {
      objData: emptyClass(),
      grades: [],
      subjects: [],
      provinces: [],
      wards: [],
    };
  },
  computed: {
    isEdit() {
      return !!this.$route.params.id;
    },
    gradeOptions() {
      return this.grades.filter(grade => Number(grade.status) === 1 || String(grade.id) === String(this.objData.grade_id));
    },
    subjectOptions() {
      return this.subjects.filter(subject => {
        const sameGrade = String(subject.grade_id) === String(this.objData.grade_id);
        const visible = Number(subject.status) === 1 || String(subject.id) === String(this.objData.subject_id);
        return sameGrade && visible;
      });
    },
  },
  methods: {
    ...mapActions(["saveTutoringClass", "detailTutoringClass", "tutoringClassOptions", "listVnWards", "loadings"]),
    onGradeChange() {
      const stillValid = this.subjectOptions.some(subject => String(subject.id) === String(this.objData.subject_id));
      if (!stillValid) this.objData.subject_id = "";
    },
    loadOptions() {
      return this.tutoringClassOptions().then(response => {
        this.grades = response.grades || [];
        this.subjects = response.subjects || [];
        this.provinces = response.provinces || [];
      });
    },
    onOnlineChange(event) {
      this.objData.is_online = event.target.checked ? 1 : 0;
      if (event.target.checked) {
        this.objData.province_code = "";
        this.objData.ward_code = "";
        this.wards = [];
      }
    },
    onProvinceChange() {
      this.objData.ward_code = "";
      this.loadWards(this.objData.province_code, "");
    },
    loadWards(code, selectedCode) {
      this.wards = [];
      if (!code) return Promise.resolve();
      return this.listVnWards(code).then(response => {
        this.wards = response.wards || [];
        const exists = this.wards.some(ward => ward.code === selectedCode);
        this.objData.ward_code = exists ? selectedCode : "";
      });
    },
    save() {
      const errors = [];
      if (!this.objData.code) errors.push("Mã lớp không được để trống");
      if (!this.objData.grade_id) errors.push("Chọn lớp");
      if (!this.objData.subject_id) errors.push("Chọn môn học");
      if (Number(this.objData.is_online) !== 1) {
        if (!this.objData.province_code) errors.push("Chọn tỉnh, thành");
        if (!this.objData.ward_code) errors.push("Chọn xã, phường");
      }
      if (!this.objData.address) errors.push("Địa chỉ không được để trống");
      if (!this.objData.schedule) errors.push("Thời gian học không được để trống");
      if (this.objData.fee === "" || this.objData.fee === null) errors.push("Học phí không được để trống");
      if (this.objData.commission === "" || this.objData.commission === null) errors.push("Phí nhận không được để trống");
      if (this.objData.tutor_type !== "GV" && this.objData.tutor_type !== "SV") errors.push("Chọn giáo viên hoặc sinh viên");
      if (errors.length) {
        errors.forEach(message => this.$error(message));
        return;
      }
      this.loadings(true);
      const payload = Object.assign({}, this.objData);
      if (!this.isEdit) delete payload.id;
      this.saveTutoringClass(payload).then(() => {
        this.loadings(false);
        this.$success(this.isEdit ? "Cập nhật lớp thành công" : "Thêm lớp thành công");
        this.$router.push({ name: "listTutoringClass" });
      }).catch(error => {
        this.loadings(false);
        const data = error && error.response && error.response.data;
        const bag = data && data.errors;
        if (data && data.message && !bag) this.$error(data.message);
        if (bag) {
          Object.keys(bag).forEach(key => {
            const messages = bag[key];
            if (messages && messages[0]) this.$error(messages[0]);
          });
          return;
        }
        this.$error("Lưu lớp thất bại");
      });
    },
    loadDetail() {
      if (!this.isEdit) return;
      this.loadings(true);
      this.detailTutoringClass({ id: this.$route.params.id }).then(response => {
        this.loadings(false);
        const data = response.data || {};
        const wardCode = data.ward_code || "";
        this.objData = Object.assign(emptyClass(), data, {
          grade_id: data.grade_id ? String(data.grade_id) : "",
          subject_id: data.subject_id ? String(data.subject_id) : "",
          province_code: Number(data.is_online) === 1 ? "" : (data.province_code || ""),
          ward_code: "",
          is_online: Number(data.is_online) === 1 ? 1 : 0,
          status: String(data.status === 0 || data.status === "0" ? 0 : 1),
          zalo_url: data.zalo_url || "",
        });
        if (Number(data.is_online) === 1) return;
        return this.loadWards(this.objData.province_code, wardCode);
      }).catch(() => {
        this.loadings(false);
        this.$error("Không tải được lớp");
      });
    },
  },
  mounted() {
    this.loadOptions().then(() => this.loadDetail()).catch(() => this.loadDetail());
  },
};
</script>
