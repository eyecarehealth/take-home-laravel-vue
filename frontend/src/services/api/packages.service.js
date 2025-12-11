import { api } from "./api";

const endpoint = "/packages";

const getAll = async () => await api.get(endpoint);

const create = async (data) => await api.post(endpoint, data);

const update = async (id, data) => await api.put(`${endpoint}/${id}`, data);

const remove = async (id) => await api.delete(`${endpoint}/${id}`);

export default {
    getAll,
    create,
    update,
    remove
}