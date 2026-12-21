import RegisterView from "../../views/auth/RegisterView.vue";
import SignInview from "../../views/auth/SignInview.vue";
import ForgotPasswordView from "../../views/auth/ForgotPasswordView.vue";
import ResetPasswordView from "../../views/auth/ResetPasswordView.vue";

export default [
  {
    path: "/register",
    name: "Register",
    component: RegisterView,
  },
  {
    path: "/login",
    name: "Login",
    component: SignInview,
  },
  {
    path: "/forgot-password",
    name: "Forgot-password",
    component: ForgotPasswordView,
  },
  {
    path: "/reset-password",
    name: "Reset-password",
    component: ResetPasswordView,
  },
];
