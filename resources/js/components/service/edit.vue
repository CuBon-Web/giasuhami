<template>
  <div>
      <div class="row">
        <div class="col-md-8 grid-margin stretch-card">
          <div class="card">
            <div class="card-body">
              <crm-form-section title="Thông tin chính">
                <div class="form-group">
                <label>Tên dịch vụ</label>
                <vs-input
                  type="text"
                  size="default"
                  placeholder="Tên bài viết"
                  class="w-100"
                  v-model="objData.name"
                />
              </div>
              <div class="form-group">
                <label>Nội dung</label>
                <TinyMce
                  v-model="objData.content[0].content"
                />
                <el-button size="small" @click="showSettingLangExist('content')">Đa ngôn ngữ</el-button>
                 <div class="dropLanguage" v-if="showLang.content == true">
                    <div class="form-group" v-for="item,index in lang" :key="index">
                        <label v-if="index != 0">{{item.name}}</label>
                        <TinyMce v-if="index != 0" v-model="objData.content[index].content" />
                    </div>
                </div>
              </div>
              <div class="form-group">
                <label>Mô tả ngắn</label>
                <vs-textarea v-model="objData.description[0].content" />
                <small class="text-muted">Nội dung hiển thị trên thẻ chương trình ở trang chủ.</small>
              </div>
              <div class="form-group">
                <label>Nhãn thẻ</label>
                <vs-input
                  type="text"
                  class="w-100"
                  placeholder="Ví dụ: Gia sư chuyên Tiểu học"
                  v-model="objData.home_tag"
                />
              </div>
              <div class="form-group">
                <label>Ảnh thẻ</label>
                <image-upload v-model="objData.image" type="avatar" :title="'service-'"></image-upload>
                <small class="text-muted">Ảnh này hiện ở vị trí icon trên thẻ chương trình.</small>
              </div>
              <div class="form-group">
                <label>Chữ nút</label>
                <vs-input type="text" class="w-100" placeholder="Đăng ký" v-model="objData.home_cta" />
              </div>
              <div class="form-group">
                <label>Liên kết nút</label>
                <vs-input type="text" class="w-100" placeholder="#dang-ky" v-model="objData.home_link" />
              </div>
              </crm-form-section>
            </div>
          </div>
          
        </div>
        <div class="col-md-4 grid-margin stretch-card">
          <div class="card">
            <div class="card-body">
              <crm-form-section title="Thiết lập">
                <div class="form-group">
                <label>Trạng thái</label>
                <vs-select v-model="objData.status"
                  >
                      <vs-select-item  value="1" text="Hiện" />
                      <vs-select-item  value="0" text="Ẩn" />
                    </vs-select>
              </div>
              <div class="form-group">
              <label>Hiển thị trang chủ</label>
              <vs-select v-model="objData.status_home">
                <vs-select-item value="1" text="Có" />
                <vs-select-item value="0" text="Không" />
              </vs-select>
            </div>
              <div class="form-group">
              <label>Kiểu thẻ</label>
              <vs-select v-model="objData.home_accent">
                <vs-select-item value="0" text="Thường" />
                <vs-select-item value="1" text="Nổi bật" />
              </vs-select>
            </div>
              </crm-form-section>
            </div>
          </div>
        </div>
        
      </div>
      <div class="row fixxed">
        <div class="col-12">
          <div class="saveButton">
            <vs-button color="primary" @click="addServices">Cập nhật</vs-button>
          </div>
        </div>
      </div>
    <!-- content-wrapper ends -->
  </div>
</template>


<script>
import { mapActions } from "vuex";
import TinyMce from "../_common/tinymce";
import { required } from "vuelidate/lib/validators";
export default {
  name: "editService",
  data() {
    return {
      showLang:{
        title:false,
        content:false,
        description:false
      },
      errors:[],
      type_cate:[],
      objData: {
        id: this.$route.params.id,
        name: "",
        content: [
          {
            lang_code:'vi',
            content:''
          }
        ],
        description: [
          {
            lang_code:'vi',
            content:''
          }
        ],
        status: "1",
        status_home: "0",
        home_tag: "",
        home_accent: "0",
        home_link: "#dang-ky",
        home_cta: "Đăng ký",
        image: ""
      },
      lang:[]
    };
  },
  components: {
    TinyMce
  },
  computed: {},
  watch: {},
  methods: {
    ...mapActions(["addService", "loadings","detailService","listLanguage"]),
    addServices(){
      this.errors = [];
      if(this.objData.name == '') this.errors.push('Tên không được để trống');
      if(this.objData.content[0].content == '') this.errors.push('Nội dung không được để trống');
      if(this.objData.description[0].content == '') this.errors.push('Mô tả không được để trống');
      if (String(this.objData.status_home) === "1" && !this.objData.home_tag) this.errors.push("Nhãn thẻ không được để trống khi hiện trang chủ");
      if (String(this.objData.status_home) === "1" && !this.objData.image) this.errors.push("Chọn ảnh cho thẻ trang chủ");
      if (this.errors.length > 0) {
        this.errors.forEach((value, key) => {
          this.$error(value)
        })
        return;
      }else{
        this.loadings(true);
        this.addService(this.objData).then(response => {
          this.loadings(false);
          this.$router.push({name:'listService'});
          this.$success('Thêm tin tức thành công');
        }).catch(error => {
          this.loadings(false);
          this.$error('Thêm tin tức thất bại');
        })
      }
    },
    showSettingLangExist(value,name = "content"){
      if(value == "name"){
        this.showLang.title = !this.showLang.title
          this.lang.forEach((value, index) => {
              if(!this.objData.name[index] && value.code != this.objData.name[0].lang_code){
                  var oj = {};
                  oj.lang_code = value.code;
                  oj.content = ''
                  this.objData.name.push(oj)
              }
          });
      }
      if(value == "content"){
        this.showLang.content = !this.showLang.content
          this.lang.forEach((value, index) => {
              if(!this.objData.content[index] && value.code != this.objData.content[0].lang_code){
                  var oj = {};
                  oj.lang_code = value.code;
                  oj.content = ''
                  this.objData.content.push(oj)
              }
          });
      }
      if(value == "description"){
        this.showLang.description = !this.showLang.description
          this.lang.forEach((value, index) => {
              if(!this.objData.description[index] && value.code != this.objData.description[0].lang_code){
                  var oj = {};
                  oj.lang_code = value.code;
                  oj.content = ''
                  this.objData.description.push(oj)
              }
          });
      }
      
    },
    parseLangField(raw) {
      if (Array.isArray(raw)) return raw.length ? raw : [{ lang_code: "vi", content: "" }];
      if (typeof raw === "string" && raw !== "") {
        try {
          const parsed = JSON.parse(raw);
          if (Array.isArray(parsed) && parsed.length) return parsed;
        } catch (e) {}
        return [{ lang_code: "vi", content: raw }];
      }
      return [{ lang_code: "vi", content: "" }];
    },
    parseName(raw) {
      if (Array.isArray(raw)) return raw[0] && raw[0].content ? raw[0].content : "";
      if (typeof raw !== "string") return "";
      try {
        const parsed = JSON.parse(raw);
        if (Array.isArray(parsed)) return parsed[0] && parsed[0].content ? parsed[0].content : "";
      } catch (e) {}
      return raw;
    },
    editById() {
      this.loadings(true);
      this.detailService(this.objData).then(response => {
        this.loadings(false);
        if(response.data == null){
          this.objData ={
                    id: this.$route.params.id,
                    name: [
                      {
                        lang_code:'vi',
                        content:''
                      }
                    ],
                    content: [
                      {
                        lang_code:'vi',
                        content:''
                      }
                    ],
                    description: [
                      {
                        lang_code:'vi',
                        content:''
                      }
                    ],
                    status: "",
                    image: ""
                  }
        }else{
          const data = response.data;
          this.objData = data;
          this.objData.content = this.parseLangField(data.content);
          this.objData.description = this.parseLangField(data.description);
          this.objData.name = this.parseName(data.name);
          this.objData.status = String(data.status == null ? 1 : data.status);
          this.objData.status_home = String(data.status_home == null ? 0 : data.status_home);
          this.objData.home_tag = data.home_tag || "";
          this.objData.home_accent = String(data.home_accent == null ? 0 : data.home_accent);
          this.objData.home_link = data.home_link || "#dang-ky";
          this.objData.home_cta = data.home_cta || "Đăng ký";
        }
      }).catch(error => {
        console.log(12);
      });
    },
    listLang(){
      this.listLanguage().then(response => {
        this.lang  = response.data
      }).catch(error => {

      })
    },
    changeLanguage(data){
      this.editById();
    }
  },
  mounted() {
    this.editById();
    this.listLang();
  }
};
</script>