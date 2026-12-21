import HomeView from "../../views/public/HomeView.vue";
import JobsView from "../../components/public/JobsView.vue";
import JobDetailView from "../../views/public/JobDetailView.vue";
import CompaniesView from "../../components/public/CompaniesView.vue";
import CompanyProfileView from "../../views/public/CompanyProfileView.vue";
import PlatformOverviewView from "@/components/public/PlatformOverviewView.vue";
export default [
  // Public home page
  {
    path: "/",
    redirect: "/home",
  },
  {
    path: "/home",
    name: "Home",
    component: HomeView,
  },

  // Public job pages
  {
    path: "/jobs",
    name: "Jobs",
    component: JobsView,
  },
  {
    path: "/jobs/:slug",
    name: "JobDetail",
    component: JobDetailView,
  },

  // Public company pages
  {
    path: "/companies",
    name: "Companies",
    component: CompaniesView,
  },
  {
    path: "/companies/:slug",
    name: "CompanyProfile",
    component: CompanyProfileView,
  },
  {
    path: "/platform",
    name: "Platform",
    component: PlatformOverviewView,
  },
];
