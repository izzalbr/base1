<script setup>
import { ref, computed, watch, onMounted, onBeforeMount } from 'vue';
import axios from 'axios';
import Swal from "sweetalert2";

// Importações de Componentes e Bibliotecas
import { Link, Head, router } from '@inertiajs/vue3';
import {
  FileTextIcon,
  CheckSquareIcon,
  ClockIcon,
  XOctagonIcon
} from "@zhuowenli/vue-feather-icons";
import Multiselect from "@vueform/multiselect";
import "@vueform/multiselect/themes/default.css";
import flatPickr from "vue-flatpickr-component";
import "flatpickr/dist/flatpickr.css";

import Layout from "@/Layouts/main.vue";
import PageHeader from "@/Components/page-header.vue";
import animationData from "@/Components/widgets/msoeawqm.json";
import animationData1 from "@/Components/widgets/gsqxdxog.json";
import Lottie from "@/Components/widgets/lottie.vue"; // Renomeado lottie para Lottie

const props = defineProps({
  users: {
    type: Array,
    default: () => [],
    required: true // Se for obrigatório
  },
  
});


// =======================================================
// 2. VARIÁVEIS REATIVAS (Antigo data())
// =======================================================
const config = ref({
  mode: "range",
  wrap: true, 
  altFormat: "M j, Y",
  altInput: true,
  dateFormat: "d M, Y",
});
const date = ref(null);
const page = ref(1);
const status = ref(null);
const status1 = ref(null);
const invoiceListModal = ref(false);
const perPage = ref(9);
const pages = ref([]);
const value = ref(null);
const searchQuery = ref(null);
const direction = ref('asc');

const invoiceWidgets = ref([
  {
    id: 1,
    label: "Users Total",
    percentage: "+89.24 %",
    percentageClass: "success",
    icon: "ri-arrow-right-up-line",
    counter: props.users.length,
    badge: "2,258",
    caption: "Invoices sent",
    feaIcon: "file-text",
    decimals: 1,
    prefix: "",
    suffix: ""
  },
  {
    id: 2,
    label: "Paid Invoices",
    percentage: "+8.09 %",
    percentageClass: "danger",
    icon: "ri-arrow-right-down-line",
    counter: "409.66",
    badge: "1,958",
    caption: "Paid by clients",
    feaIcon: "check-square",
    decimals: 2,
    prefix: "$",
    suffix: "k"
  },
  {
    id: 3,
    label: "Unpaid Invoices",
    percentage: "+9.01 %",
    percentageClass: "danger",
    icon: "ri-arrow-right-down-line",
    counter: "136.98",
    badge: "338",
    caption: "Unpaid by clients",
    feaIcon: "clock",
    decimals: 2,
    prefix: "$",
    suffix: "k"
  },
  {
    id: 4,
    label: "Cancelled Invoices",
    percentage: "+7.55 %",
    percentageClass: "success",
    icon: "ri-arrow-right-up-line",
    counter: "84.2",
    badge: "502",
    caption: "Cancelled by clients",
    feaIcon: "x-octagon",
    decimals: 1,
    prefix: "$",
    suffix: "k"
  },
]);



// ATRIBUIÇÃO: Copia a prop 'users' para o estado reativo local 'invoiceList'
// Isso permite que você modifique a lista localmente sem erro de mutação de prop.
const invoiceList = ref(props.users); 

// ... (Resto das variáveis não essenciais para a questão, como widgets e lottie)

const defaultOptions = ref({ animationData: animationData });
const defaultOptions1 = ref({ animationData: animationData1 });
const deleteModal = ref(false);
const event = ref({ _id: "" });


// =======================================================
// 3. FUNÇÕES E MÉTODOS
// =======================================================
function paginate(list) {
  let p = page.value;
  let pp = perPage.value;
  let from = p * pp - pp;
  let to = p * pp;
  return list.slice(from, to);
}

function setPages() {
  let numberOfPages = Math.ceil(invoiceList.value.length / perPage.value);
  pages.value = [];
  for (let index = 1; index <= numberOfPages; index++) {
    pages.value.push(index);
  }
}

function SearchData() {
  status.value = status1.value;
}

function deleteMultiple() {
  // Lógica de manipulação de DOM e exclusão (mantida)
  let ids_array = [];
  var items = document.getElementsByName("chk_child");
  items.forEach(function (ele) {
    if (ele.checked == true) {
      var trNode = ele.parentNode.parentNode.parentNode;
      var id = trNode.querySelector(".id a").innerHTML;
      ids_array.push(id);
    }
  });

  if (typeof ids_array !== "undefined" && ids_array.length > 0) {
    if (confirm("Are you sure you want to delete this?")) {
      let cusList = invoiceList.value;
      ids_array.forEach(function (id) {
        cusList = cusList.filter(function (orders) {
          return orders.invoiceId != id;
        });
      });
      invoiceList.value = cusList;
      
      document.getElementById("checkAll").checked = false;
      var itemss = document.getElementsByName("chk_child");
      itemss.forEach(function (ele) {
        if (ele.checked == true) {
          ele.checked = false;
          ele.closest("tr").classList.remove("table-active");
        }
      });
    }
  } else {
    Swal.fire({
      title: "Please select at least one checkbox",
      confirmButtonClass: "btn btn-info",
      buttonsStyling: false,
      showCloseButton: true,
    });
  }
}

function deleteModalToggle(data) {
  deleteModal.value = true;
  event.value._id = data;
}

function deleteData() {
  
  if (event.value._id) {

    router.delete(route('users.destroy', event.value._id), {
      
      onSuccess: () => {
        router.visit(route('users.index'), {
            preserveScroll: true // Mantém a posição do scroll
        });
        Swal.fire({
          title: 'Excluído!',
          text: 'O usuário foi excluído com sucesso.',
          icon: 'success',
          confirmButtonText: 'OK'
        });
      },
      onError: (errors) => {
        console.error("Erro ao excluir:", errors);
        Swal.fire({
          title: 'Erro!',
          text: 'Ocorreu um erro ao excluir o item. Tente novamente.',
          icon: 'error',
          confirmButtonText: 'OK'
        });
      },
      
      onFinish: () => {
        router.reload();
        deleteModal.value = false;

      }
    });
  }
}

function onSort(column) {
  direction.value = direction.value === 'asc' ? 'desc' : 'asc';
  const sortedArray = [...invoiceList.value];
  sortedArray.sort((a, b) => {
    const res = a[column] < b[column] ? -1 : a[column] > b[column] ? 1 : 0;
    return direction.value === 'asc' ? res : -res;
  });
  invoiceList.value = sortedArray;
}

function trimWords(value) {
  return value.split(" ").splice(0, 20).join(" ") + "...";
}


// =======================================================
// 4. COMPUTED E WATCHERS
// =======================================================
const displayedPosts = computed(() => {
  return paginate(invoiceList.value);
});

const resultQuery = computed(() => {
  // ... (Lógica de pesquisa e filtro usando displayedPosts.value, searchQuery.value e status.value)
  if (searchQuery.value) {
    const search = searchQuery.value.toLowerCase();
    return displayedPosts.value.filter((data) => {
      return data.invoiceId.toLowerCase().includes(search) ||
        data.name.toLowerCase().includes(search) ||
        // ... (resto da sua lógica de filtro)
        data.status.toLowerCase().includes(search);
    });
  } else if (status.value !== null) {
    return displayedPosts.value.filter((data) => {
      return data.status === status.value || status.value == 'all';
    });
  } else {
    return displayedPosts.value;
  }
});

// Watcher para redefinir a paginação quando a lista de faturas muda
watch(invoiceList, () => {
  setPages();
}, { immediate: true }); // Usamos { immediate: true } para rodar na primeira vez


// =======================================================
// 5. CICLO DE VIDA
// =======================================================

// O onBeforeMount para o AXIOS FOI REMOVIDO, pois 'invoiceList' já está preenchida pela prop 'users'.

onMounted(() => {
  // Lógica de manipulação de DOM para checkboxes (mantida)
  var checkAll = document.getElementById("checkAll");
  if (checkAll) {
    checkAll.onclick = function () {
      var checkboxes = document.querySelectorAll(
        '.form-check-all input[type="checkbox"]'
      );
      // ... (restante da lógica de checkAll)
    };
  }

  var checkboxes = document.querySelectorAll('#invoiceList .form-check-input');
  // ... (restante da lógica de mudança de checkbox)
});


</script>

<template>
  <Layout>
    <PageHeader title="Users List" pageTitle="Users" />
    <BRow>
      <BCol xl="3" md="6" v-for="(item, index) of invoiceWidgets" :key="index">
        <BCard no-body class="card-animate">
          <BCardBody>
            <div class="d-flex align-items-center">
              <div class="flex-grow-1">
                <p class="text-uppercase fw-medium text-muted mb-0">{{ item.label }}</p>
              </div>
              <div class="flex-shrink-0">
                <h5 :class="`text-${item.percentageClass} fs-14 mb-0`">
                  <i :class="`${item.icon} fs-13 align-middle`"></i> {{ item.percentage }}
                </h5>
              </div>
            </div>
            <div class="d-flex align-items-end justify-content-between mt-4">
              <div>
                <h4 class="fs-22 fw-semibold ff-secondary mb-4">{{ item.prefix }}{{ item.counter }}{{ item.suffix }}
                </h4>
                <BBadge class="bg-warning me-1">{{ item.badge }}</BBadge> <span class="text-muted">
                  {{ item.caption }}</span>
              </div>
              <div class="avatar-sm flex-shrink-0">
                <span class="avatar-title bg-light rounded fs-3">
                  <template v-if="item.feaIcon == 'file-text'">
                    <FileTextIcon class="text-success icon-md" />
                  </template>
                  <template v-if="item.feaIcon == 'check-square'">
                    <CheckSquareIcon class="text-success icon-md" />
                  </template>
                  <template v-if="item.feaIcon == 'clock'">
                    <ClockIcon class="text-success icon-md" />
                  </template>
                  <template v-if="item.feaIcon == 'x-octagon'">
                    <XOctagonIcon class="text-success icon-md" />
                  </template>
                </span>
              </div>
            </div>
          </BCardBody>
        </BCard>
      </BCol>
    </BRow>

    <BRow>
      <BCol lg="12">
        <BCard no-body id="invoiceList">
          <BCardHeader class="border-0">
            <div class="d-flex align-items-center">
              <h5 class="card-title mb-0 flex-grow-1">Users</h5>
              <div class="flex-shrink-0">
                <div class="d-flex gap-2 flex-wrap">
                  <BButton variant="danger" class="me-1" id="remove-actions" @click="deleteMultiple">
                    <i class="ri-delete-bin-2-line"></i>
                  </BButton>
                  <Link :href="route('users.create')" class="btn btn-secondary"><i class="ri-add-line align-bottom me-1"></i>
                    Create user</Link>
                </div>
              </div>
            </div>
          </BCardHeader>

          <BCardBody class="bg-light-subtle border border-dashed border-start-0 border-end-0">
            <b-form>
              <BRow class="g-3">
                <BCol xxl="5" sm="12">
                  <div class="search-box">
                    <input type="text" class="form-control search bg-light border-light" v-model="searchQuery"
                      placeholder="Search for customer, email, country, status or something...">
                    <i class="ri-search-line search-icon"></i>
                  </div>
                </BCol>
                <BCol xxl="3" sm="4">

                  <flat-pickr v-model="date" :config="config" class="form-control bg-light border-light"
                    placeholder="Select date"></flat-pickr>
                </BCol>
                <BCol xxl="3" sm="4">
                  <div class="input-light">

                    <Multiselect class="form-control" v-model="status1" :close-on-select="true" :searchable="true"
                      :create-option="true" :options="[
                        { value: 'all', label: 'all' },
                        { value: 'Unpaid', label: 'Unpaid' },
                        { value: 'Paid', label: 'Paid' },
                        { value: 'Cancel', label: 'Cancel' },
                        { value: 'Refund', label: 'Refund' },
                      ]" />

                  </div>
                </BCol>

                <BCol xxl="1" sm="4">
                  <BButton type="button" variant="primary" class="w-100" @click="SearchData">
                    <i class="ri-equalizer-fill me-1 align-bottom"></i> Filters
                  </BButton>
                </BCol>
              </BRow>
            </b-form>
          </BCardBody>
          <BCardBody>
            <div>
              <div class="table-responsive table-card">
                <table class="table align-middle table-nowrap" id="invoiceTable">
                  <thead class="text-muted">
                    <tr>
                      <th scope="col" style="width: 50px;">
                        <div class="form-check">
                          <input class="form-check-input" type="checkbox" id="checkAll" value="option">
                        </div>
                      </th>
                      <th class="sort text-uppercase" data-sort="invoice_id" @click="onSort('ID')">ID</th>
                      <th class="sort text-uppercase" data-sort="customer_name" @click="onSort('name')">Name</th>
                      <th class="sort text-uppercase" data-sort="email" @click="onSort('email')">Email</th>
                      <th class="sort text-uppercase" data-sort="roles" @click="onSort('roles')">Roles</th>
                     <!--  <th class="sort text-uppercase" data-sort="date" @click="onSort('date')">Date</th>
                      <th class="sort text-uppercase" data-sort="invoice_amount" @click="onSort('amount')">Amount</th>
                      <th class="sort text-uppercase" data-sort="status" @click="onSort('status')">Payment Status</th>
                      <th class="sort text-uppercase" data-sort="action">Action</th> -->
                    </tr>
                  </thead>
                  <tbody class="list form-check-all">
                    <tr v-for="(item, index) of resultQuery" :key="index">
                      <th scope="row">
                        <div class="form-check">
                          <input class="form-check-input" type="checkbox" name="chk_child" value="option1">
                        </div>
                      </th>
                      <td class="id">
                        <span  class="fw-medium link-primary">{{ item.id }}
                        </span>
                      </td>
                      <td class="customer_name">
                        <Link :href="route('users.show', item.id)" class="text-body d-flex align-items-center">
                            <div class="d-flex align-items-center" v-if="item.img">
                            <img :src="item.image_src" alt="" class="avatar-xs rounded-circle me-2" />
                            {{ item.name }}
                            </div>
                        
                        <div v-if="!item.img" class="d-flex align-items-center">
                          <div class="flex-shrink-0 avatar-xs me-2">
                            <div class="avatar-title bg-success-subtle text-success rounded-circle fs-13">
                              {{ item.name.charAt(0) }}
                            </div>

                          </div>
                          {{ item.name }}
                        </div>
                        </Link>
                      </td>
                      <td class="email">{{ item.email }}</td>
                        <!--  <td class="country">{{ item.country }}</td>
                      <td class="date">{{ item.date }} <small class="text-muted">{{ item.time }}</small></td>
                      <td class="invoice_amount">${{ item.amount }}</td>
                      <td class="status"><span class="badge text-uppercase" :class="{
                        'bg-success-subtle text-success': item.status == 'Paid',
                        'bg-warning-subtle text-warning': item.status == 'Unpaid',
                        'bg-danger-subtle text-danger': item.status == 'Cancel',
                        'bg-primary-subtle text-primary': item.status == 'Refund',
                        'bg-info-subtle text-info': item.status == 'Active',
                      }">{{ item.status }}</span></td> -->
                      <td class="roles">
                        <span v-for="role in item.roles" key="1" class="badge bg-success me-1">
                          {{ role.name }}
                        </span>
                      </td>
                      <td>
                        <BDropdown variant="link" class="card-header-dropdown"
                          toggle-class="btn btn-soft-secondary btn-sm arrow-none" menu-class="dropdown-menu-end"
                          :offset="{ alignmentAxis: -130, crossAxis: 0, mainAxis: 10 }">
                          <template #button-content><i class="ri-more-fill align-middle"></i></template>
                          <BDropdownItem :href="route('users.show', item.id)"><i class="ri-eye-fill align-bottom me-2 text-muted"></i>View</BDropdownItem>
                          <BDropdownItem :href="route('users.edit', item.id) "><i class="ri-pencil-fill align-bottom me-2 text-muted"></i>Edit</BDropdownItem>

                          <li class="dropdown-divider"></li>
                          <BDropdownItem @click="deleteModalToggle(item.id)" ><i class="ri-delete-bin-fill align-bottom me-2 text-danger"></i><span class="text-danger">Delete</span>
                          </BDropdownItem>
                        </BDropdown>
                      </td>
                    </tr>
                  </tbody>
                </table>
                <div class="noresult" v-if="resultQuery.length < 1">
                  <div class="text-center">
                    <lottie class="avatar-xl" colors="primary:#121331,secondary:#08a88a" :options="defaultOptions"
                      :height="75" :width="75" />
                    <h5 class="mt-2">Sorry! No Result Found</h5>
                    <p class="text-muted mb-0">We've searched more than 150+ Orders We did not find any
                      orders for you search.</p>
                  </div>
                </div>
              </div>
              <div class="d-flex justify-content-end mt-3" v-if="resultQuery.length >= 1">
                <div class="pagination-wrap hstack gap-2">
                  <BLink class="page-item pagination-prev" href="#" :disabled="page <= 1" @click="page--">
                    Previous
                  </BLink>
                  <ul class="pagination listjs-pagination mb-0">
                    <li :class="{
                      active: pageNumber == page,
                      disabled: pageNumber == '...',
                    }" v-for="(pageNumber, index) in pages" :key="index" @click="page = pageNumber">
                      <BLink class="page" href="#">{{ pageNumber }}</BLink>
                    </li>
                  </ul>
                  <BLink class="page-item pagination-next" href="#" :disabled="page >= pages.length" @click="page++">
                    Next
                  </BLink>
                </div>
              </div>
            </div>
          </BCardBody>
        </BCard>
      </BCol>
    </BRow>

    <!-- remove modal  -->
    <BModal v-model="deleteModal" modal-class="zoomIn" hide-footer no-close-on-backdrop centered>
      <div class="mt-2 text-center">
        <lottie class="avatar-xl" colors="primary:#f7b84b,secondary:#f06548" :options="defaultOptions1" :height="75"
          :width="75" />
        <div class="mt-4 pt-2 fs-15 mx-4 mx-sm-5">
          <h4>Are you sure ?</h4>
          <p class="text-muted mx-4 mb-0">Are you sure you want to remove this record ?</p>
        </div>
      </div>
      <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
        <button type="button" class="btn w-sm btn-light" @click="deleteModal = false">Close</button>
        <button type="button" class="btn w-sm btn-danger" id="delete-record" @click="deleteData">Yes, Delete
          It!</button>
      </div>
    </BModal>
  </Layout>
</template>
