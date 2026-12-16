<template>
  <div>
    <div class="row">
      <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">
            <h4 class="card-title">Danh sách lớp gia sư</h4>
            <vs-button
              type="gradient"
              style="float:right;"
              :disabled="!$hasPermission('tutoringclass.create')"
              @click="$goIfAllowed('tutoringclass.create', { name: 'addTutoringClass' }, 'Bạn không có quyền thêm lớp.')"
            >Thêm mới</vs-button>
            <vs-input icon="search" placeholder="Mã lớp, môn, tỉnh, xã" v-model="keyword" @keyup="search" />
            <vs-table stripe :data="list" max-items="10" pagination>
              <template slot="thead">
                <vs-th>Mã lớp</vs-th>
                <vs-th>Môn / lớp</vs-th>
                <vs-th>Tỉnh</vs-th>
                <vs-th>Xã</vs-th>
                <vs-th>Yêu cầu</vs-th>
                <vs-th>Học phí</vs-th>
                <vs-th>Phí nhận</vs-th>
                <vs-th>Trạng thái</vs-th>
                <vs-th>Hành động</vs-th>
              </template>
              <template slot-scope="{data}">
                <vs-tr :key="tr.id" v-for="tr in data">
                  <vs-td>{{ tr.code }}</vs-td>
                  <vs-td>{{ classLabel(tr) }}</vs-td>
                  <vs-td>{{ Number(tr.is_online) === 1 ? "Online" : tr.province }}</vs-td>
                  <vs-td>{{ Number(tr.is_online) === 1 ? "Toàn quốc" : tr.ward }}</vs-td>
                  <vs-td>{{ tr.tutor_type === 'GV' ? 'Giáo viên' : 'Sinh viên' }}</vs-td>
                  <vs-td>{{ formatFee(tr.fee) }}</vs-td>
                  <vs-td>{{ tr.commission }}%</vs-td>
                  <vs-td>
                    <vs-chip :color="Number(tr.status) === 1 ? 'success' : 'danger'">
                      {{ Number(tr.status) === 1 ? 'Hiện' : 'Ẩn' }}
                    </vs-chip>
                  </vs-td>
                  <vs-td>
                    <router-link :to="{ name: 'editTutoringClass', params: { id: tr.id } }">
                      <vs-button vs-type="gradient" size="small" color="success" icon="edit"></vs-button>
                    </router-link>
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

export default {
  data() {
    return {
      list: [],
      keyword: "",
      id_item: "",
      timer: null,
    };
  },
  methods: {
    ...mapActions(["listTutoringClass", "deleteTutoringClass", "loadings"]),
    classLabel(row) {
      const subject = row.subject_item && row.subject_item.name;
      const grade = row.grade_level && row.grade_level.name;
      if (subject && grade) return subject + " · " + grade;
      return row.subject;
    },
    formatFee(fee) {
      const value = Number(fee) || 0;
      return value.toLocaleString("vi-VN") + "đ";
    },
    loadList() {
      this.loadings(true);
      this.listTutoringClass({ keyword: this.keyword })
        .then(response => {
          this.loadings(false);
          this.list = response.data || [];
        })
        .catch(() => {
          this.loadings(false);
        });
    },
    search() {
      if (this.timer) {
        clearTimeout(this.timer);
        this.timer = null;
      }
      this.timer = setTimeout(() => {
        this.loadList();
      }, 400);
    },
    confirmDestroy(id) {
      this.id_item = id;
      this.$vs.dialog({
        type: "confirm",
        color: "danger",
        title: "Bạn có chắc chắn",
        text: "Xóa lớp này",
        accept: this.destroy,
      });
    },
    destroy() {
      this.loadings(true);
      this.deleteTutoringClass({ id: this.id_item }).then(() => {
        this.loadings(false);
        this.$success("Xóa lớp thành công");
        this.loadList();
      }).catch(() => {
        this.loadings(false);
        this.$error("Xóa lớp thất bại");
      });
    },
  },
  mounted() {
    this.loadList();
  },
};
</script>
