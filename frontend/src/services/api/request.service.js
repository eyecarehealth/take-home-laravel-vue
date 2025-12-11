import { api } from "./api";

const endpoint = "/request";

const generateFile = async (data) => await api.post(`${endpoint}/generateFile`, data, {
    responseType: 'blob'
});

export default {
    generateFile
}