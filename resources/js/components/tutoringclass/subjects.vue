<template>
  <div>
    <div class="row">
      <div class="col-md-4 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">
            <h4 class="card-title">{{ form.id ? "Sửa môn học" : "Thêm môn học" }}</h4>
            <div class="form-group">
              <label>Lớp</label>
              <select class="form-control" v-model="form.grade_id">
                <option value="">Chọn lớp</option>
                <option v-for="grade in grades" :key="grade.id" :value="String(grade.id)">{{ grade.name }}</option>
              </select>
            </div>
            <div class="form-group">
              <label>Tên môn</label>
              <vs-input class="w-100" v-model="form.name" placeholder="Toán" />
            </div>
            <div class="form-group">
              <label>Thứ tự</label>
              <vs-input class="w-100" type="number" v-model="form.sort" />
            </div>
            <div class="form-group">
              <label>Trạng thái</label>
              <select class="form-control" v-model="form.status">
                <option value="1">Hiện</option>
                <option value="0">Ẩn</option>
              </select>
            </div>
            <vs-button color="primary" @click="save">{{ form.id ? "Lưu" : "Thêm mới" }}</vs-button>
            <vs-button v-if="form.id" color="dark" type="border" class="ml-2" @click="resetForm">Hủy</vs-button>
          </div>
        </div>
      </div>
      <div class="col-md-8 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">
            <h4 class="card-title">Môn học theo lớp</h4>
            <p class="card-description">Mỗi môn thuộc một lớp. Cùng tên môn có thể tạo lại cho lớp khác.</p>
            <vs-table stripe :data="list" max-items="12" pagination>
              <template slot="thead">
                <vs-th>Lớp</vs-th>
                <vs-th>Môn học</vs-th>
                <vs-th>Thứ tự</vs-th>
                <vs-th>Trạng thái</vs-th>
                <vs-th>Hành động</vs-th>
              </template>
              <template slot-scope="{data}">
                <vs-tr :key="tr.id" v-for="tr in data">
                  <vs-td>{{ tr.grade_level ? tr.grade_level.name : "—" }}</vs-td>
                  <vs-td>{{ tr.name }}</vs-td>
                  <vs-td>{{ tr.sort }}</vs-td>
                  <vs-td>
                    <vs-chip :color="Number(tr.status) === 1 ? 'success' : 'danger'">
                      {{ Number(tr.status) === 1 ? "Hiện" : "Ẩn" }}
                    </vs-chip>
                  </vs-td>
                  <vs-td>
                    <vs-button vs-type="gradient" size="small" color="success" icon="edit" @click="editRow(tr)"></vs-button>
                    <vs-button vs-type="gradient" size="small" color="red" icon="delete_forever" @click="confirmDestroy(tr.id)"></vs-button>
                  </vs-td>
                </vs-tr>
              </template>
            </vs-table>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { mapActions } from "vuex";

function emptySubject() {
  return { id: "", grade_id: "", name: "", sort: 0, status: "1" };
}

export default {
  data() {
    return {
      list: [],
      grades: [],
      form: emptySubject(),
      id_item: "",
    };
  },
  methods: {
    ...mapActions(["listTutoringSubject", "saveTutoringSubject", "deleteTutoringSubject", "tutoringClassOptions", "loadings"]),
    resetForm() {
      this.form = emptySubject();
    },
    loadList() {
      this.loadings(true);
      this.listTutoringSubject().then(response => {
        this.loadings(false);
        this.list = response.data || [];
      }).catch(() => {
        this.loadings(false);
      });
    },
    loadGrades() {
      this.tutoringClassOptions().then(response => {
        this.grades = response.grades || [];
      });
    },
    editRow(row) {
      this.form = {
        id: row.id,
        grade_id: String(row.grade_id || ""),
        name: row.name,
        sort: row.sort,
        status: String(Number(row.status) === 0 ? 0 : 1),
      };
    },
    save() {
      const errors = [];
      if (!this.form.grade_id) errors.push("Chọn lớp cho môn học");
      if (!this.form.name) errors.push("Tên môn không được để trống");
      if (errors.length) {
        errors.forEach(message => this.$error(message));
        return;
      }
      this.loadings(true);
      const payload = Object.assign({}, this.form);
      if (!payload.id) delete payload.id;
      this.saveTutoringSubject(payload).then(() => {
        this.loadings(false);
        this.$success("Lưu môn học thành công");
        this.resetForm();
        this.loadList();
      }).catch(error => {
        this.loadings(false);
        this.showError(error, "Lưu môn học thất bại");
      });
    },
    confirmDestroy(id) {
      this.id_item = id;
      this.$vs.dialog({
        type: "confirm",
        color: "danger",
        title: "Bạn có chắc chắn",
        text: "Xóa môn học này",
        accept: this.destroy,
      });
    },
    destroy() {
      this.loadings(true);
      this.deleteTutoringSubject({ id: this.id_item }).then(() => {
        this.loadings(false);
        this.$success("Xóa môn học thành công");
        if (String(this.form.id) === String(this.id_item)) this.resetForm();
        this.loadList();
      }).catch(error => {
        this.loadings(false);
        this.showError(error, "Xóa môn học thất bại");
      });
    },
    showError(error, fallback) {
      const message = error && error.response && error.response.data && error.response.data.message;
      const bag = error && error.response && error.response.data && error.response.data.errors;
      if (bag) {
        Object.keys(bag).forEach(key => {
          if (bag[key] && bag[key][0]) this.$error(bag[key][0]);
        });
        return;
      }
      this.$error(message || fallback);
    },
  },
  mounted() {
    this.loadGrades();
    this.loadList();
  },
};
</script>
