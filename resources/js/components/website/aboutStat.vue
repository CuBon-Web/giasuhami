<template>
  <div>
    <h3 class="page-title">Con số nổi bật (Giới thiệu)</h3>
    <div class="row">
      <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">
            <div
              class="row"
              v-for="(item, key) in objData"
              :key="'stat-' + key"
              style="margin-bottom: 8px"
            >
              <div class="col-md-12 mb-2 d-flex align-items-center justify-content-between">
                <strong>Mục #{{ key + 1 }}</strong>
                <label
                  v-if="objData.length > 1"
                  style="cursor: pointer; margin: 0"
                  title="Xóa mục"
                  @click="removeItem(key)"
                >
                  <vs-icon icon="clear"></vs-icon>
                </label>
              </div>

              <div class="col-md-4">
                <div class="form-group">
                  <label>Số <span class="text-danger">*</span></label>
                  <vs-input
                    type="text"
                    v-model="item.value"
                    size="default"
                    placeholder="VD: 2010"
                    class="w-100"
                  />
                </div>
              </div>
              <div class="col-md-2">
                <div class="form-group">
                  <label>Hậu tố</label>
                  <vs-input
                    type="text"
                    v-model="item.suffix"
                    size="default"
                    placeholder="VD: +"
                    class="w-100"
                  />
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label>Nhãn <span class="text-danger">*</span></label>
                  <vs-input
                    type="text"
                    v-model="item.label"
                    size="default"
                    placeholder="VD: Năm thành lập"
                    class="w-100"
                  />
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label>Trạng thái</label>
                  <vs-select v-model="item.status">
                    <vs-select-item value="1" text="Hiện" />
                    <vs-select-item value="0" text="Ẩn" />
                  </vs-select>
                </div>
              </div>

              <hr style="border: 0.5px solid #04040426; width: 100%; margin: 16px 0" />
            </div>

            <vs-button color="primary" @click="saveItems">Lưu</vs-button>
            <vs-button color="success" @click="addItem">Thêm mục</vs-button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { mapActions } from "vuex";

const defaultItem = () => ({
  value: "",
  suffix: "",
  label: "",
  status: "1",
});

export default {
  name: "aboutStat",
  data() {
    return {
      objData: [defaultItem()],
    };
  },
  methods: {
    ...mapActions(["saveAboutStat", "listAboutStat", "loadings"]),

    saveItems() {
      const invalid = this.objData.findIndex(
        (it) => !String(it.value || "").trim() || !String(it.label || "").trim()
      );
      if (invalid !== -1) {
        this.$error(`Mục #${invalid + 1}: Số và nhãn không được để trống.`);
        return;
      }
      this.loadings(true);
      this.saveAboutStat({ data: this.objData })
        .then(() => {
          this.loadings(false);
          this.$success("Lưu thành công");
          this.loadItems();
        })
        .catch(() => {
          this.loadings(false);
          this.$error("Lưu thất bại");
        });
    },

    addItem() {
      this.objData.push(defaultItem());
    },

    removeItem(i) {
      this.objData.splice(i, 1);
    },

    loadItems() {
      this.loadings(true);
      this.listAboutStat()
        .then((response) => {
          this.loadings(false);
          const rows = response.data || [];
          this.objData = rows.length
            ? rows.map((r) => ({
                ...defaultItem(),
                ...r,
                suffix: r.suffix || "",
                status: String(r.status ?? 1),
              }))
            : [defaultItem()];
        })
        .catch(() => {
          this.loadings(false);
        });
    },
  },
  mounted() {
    this.loadItems();
  },
};
</script>
