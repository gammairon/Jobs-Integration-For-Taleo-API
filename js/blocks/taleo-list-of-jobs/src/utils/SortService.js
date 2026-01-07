export class SortService {
    static applySort(jobs, sort) {
        if (!sort?.field)
            return jobs;

        const sorted = [...jobs];

        sorted.sort((a, b) => {
            const aVal = this.#getFieldValue(a, sort.field);
            const bVal = this.#getFieldValue(b, sort.field);

            if (aVal < bVal) return sort.direction === "asc" ? -1 : 1;
            if (aVal > bVal) return sort.direction === "asc" ? 1 : -1;
            return 0;
        });

        return sorted;
    }

    // === Privat methods ===
    static #getFieldValue(job, field) {
        const val = job[field];

        if (Array.isArray(val)) {
            return val[0]?.title?.toString().toLowerCase() ?? "";
        }

        return val?.toString().toLowerCase() ?? "";
    }
}
