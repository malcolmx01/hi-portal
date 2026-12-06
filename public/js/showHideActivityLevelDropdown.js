const LOCATION_LEVELS = ['regional', 'province', 'city', 'barangay'];

const LEVEL_CONTAINERS = {
  regional: '#regionDiv',
  province: '#provinceDiv',
  city:     '#cityDiv',
  barangay: '#barangayDiv',
};

function updateLocationFields(selectedLevel) {
  const depth = LOCATION_LEVELS.indexOf(selectedLevel); // -1 if none/unknown

  LOCATION_LEVELS.forEach((level, index) => {
    $(LEVEL_CONTAINERS[level]).toggle(index <= depth);
  });
}

