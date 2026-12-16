import { HTTP } from '../../core/plugins/http'

export const listTutoringClass = ({ commit }, opt) => {
  return new Promise((resolve, reject) => {
    HTTP.post('/api/tutoring-class/list', opt).then(response => {
      return resolve(response.data);
    }).catch(error => {
      return reject(error);
    })
  });
};

export const saveTutoringClass = ({ commit }, opt) => {
  return new Promise((resolve, reject) => {
    HTTP.post('/api/tutoring-class/save', opt).then(response => {
      return resolve(response.data);
    }).catch(error => {
      return reject(error);
    })
  });
};

export const detailTutoringClass = ({ commit }, opt) => {
  return new Promise((resolve, reject) => {
    HTTP.get('/api/tutoring-class/edit/' + opt.id).then(response => {
      return resolve(response.data);
    }).catch(error => {
      return reject(error);
    })
  });
};

export const listVnWards = ({ commit }, code) => {
  return new Promise((resolve, reject) => {
    HTTP.get('/api/tutoring-class/wards/' + code).then(response => {
      return resolve(response.data);
    }).catch(error => {
      return reject(error);
    })
  });
};

export const tutoringClassOptions = () => {
  return new Promise((resolve, reject) => {
    HTTP.get('/api/tutoring-class/options').then(response => {
      return resolve(response.data);
    }).catch(error => {
      return reject(error);
    })
  });
};

export const listTutoringGrade = () => {
  return new Promise((resolve, reject) => {
    HTTP.post('/api/tutoring-class/grade/list', {}).then(response => {
      return resolve(response.data);
    }).catch(error => {
      return reject(error);
    })
  });
};

export const saveTutoringGrade = ({ commit }, opt) => {
  return new Promise((resolve, reject) => {
    HTTP.post('/api/tutoring-class/grade/save', opt).then(response => {
      return resolve(response.data);
    }).catch(error => {
      return reject(error);
    })
  });
};

export const deleteTutoringGrade = ({ commit }, opt) => {
  return new Promise((resolve, reject) => {
    HTTP.get('/api/tutoring-class/grade/delete/' + opt.id).then(response => {
      return resolve(response.data);
    }).catch(error => {
      return reject(error);
    })
  });
};

export const listTutoringSubject = () => {
  return new Promise((resolve, reject) => {
    HTTP.post('/api/tutoring-class/subject/list', {}).then(response => {
      return resolve(response.data);
    }).catch(error => {
      return reject(error);
    })
  });
};

export const saveTutoringSubject = ({ commit }, opt) => {
  return new Promise((resolve, reject) => {
    HTTP.post('/api/tutoring-class/subject/save', opt).then(response => {
      return resolve(response.data);
    }).catch(error => {
      return reject(error);
    })
  });
};

export const deleteTutoringSubject = ({ commit }, opt) => {
  return new Promise((resolve, reject) => {
    HTTP.get('/api/tutoring-class/subject/delete/' + opt.id).then(response => {
      return resolve(response.data);
    }).catch(error => {
      return reject(error);
    })
  });
};

export const deleteTutoringClass = ({ commit }, opt) => {
  return new Promise((resolve, reject) => {
    HTTP.get('/api/tutoring-class/delete/' + opt.id).then(response => {
      return resolve(response.data);
    }).catch(error => {
      return reject(error);
    })
  });
};
