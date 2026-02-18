export const formatNumberWithSpaces = (value) => {
  if (value === null || value === undefined || value === '') return '0';
  
  const num = value.toString().replace(/\s/g, '');
  return num.replace(/\B(?=(\d{3})+(?!\d))/g, ' ');
};