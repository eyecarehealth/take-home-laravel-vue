import axios from "axios";

const baseURL = process.env.VUE_APP_API_BASE_URL || "";
const apiPrefix = process.env.VUE_APP_API_PREFIX || "";

export const api = axios.create({
  baseURL: baseURL + apiPrefix,
  headers: {
    "Content-Type": "application/json",
    Accept: "application/json",
  },
  withCredentials: false,
});