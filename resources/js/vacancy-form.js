const opportunityType = document.querySelector('[data-opportunity-type]');
const internshipFields = document.querySelector('[data-internship-fields]');

if (opportunityType && internshipFields) {
    const sync = () => {
        const isInternship = opportunityType.value === 'internship';

        internshipFields.classList.toggle('hidden', !isInternship);
        internshipFields.querySelectorAll('[data-internship-required]').forEach((field) => {
            field.required = isInternship;
        });
    };

    opportunityType.addEventListener('change', sync);
    sync();
}
