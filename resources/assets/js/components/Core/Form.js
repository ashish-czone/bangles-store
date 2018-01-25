import React, {Component} from 'react'
import {FormGroup,ControlLabel,FormControl,HelpBlock, Button,InputGroup, Checkbox, Radio} from 'react-bootstrap'
import Spinner from './Spinner'
import ValidationErrors from './ValidationErrors'
import FlashMessage from './FlashMessage'
import FileReaderInput from 'react-file-reader-input';
import TinyMCE from 'react-tinymce';

class Input extends Component{

    constructor(props){
        super(props);
        let value, checked, checkedList = [];
        if(typeof this.props.name !== 'function'){
            let key = this.props.name.replace(/\]\[/g, '.').replace('[', '.').replace(']', '');
            value = this.props.value || (this.props.model && getObjectValue(this.props.model, key));
        }
        if(this.props.type === 'checkbox' && !this.props.options){
            checked = value === 1;
        }
        if(this.props.type === 'checkbox' && this.props.options && this.props.model){
            let keys = this.props.name(0).replace(/\]\[/g, '.').replace('[', '.').replace(']', '').split(".");
            this.props.model[keys[0]] && this.props.model[keys[0]].map((item, index) => {
                checkedList.push(item[keys[2]]);
            })
        }
        this.state = {
            value: value,
            files: [],
            checked: checked,
            checkedList: checkedList
        };
    }

    handleChange(e) {
        if(e.target.type === 'checkbox' || e.target.type === 'radio'){
            this.setState({checked: e.target.checked})
        }else{
            this.setState({ value: e.target.value });
        }

        if(this.props.onChange){
            this.props.onChange(e);
        }
    }

    handleMultiChange(key, index, e){
        if(e.target.checked){
            this.state.checkedList.push(parseInt(key));
            this.setState({checkedList:this.state.checkedList});
        }else{
            let checkedList = []
            this.state.checkedList.map((id) => {
                if(id !== parseInt(key)){
                    checkedList.push(id);
                }
            });
            this.setState({checkedList:checkedList});
        }
    }

    handleEditorChange(e) {
        //console.log(e.target.getContent());
        e.target.save();
    }

    handleFileAdd(e, results){
        results.forEach(result => {
            const [e, file] = result;
            //this.props.dispatch(uploadFile(e.target.result));
            console.log(`Successfully uploaded ${file.name}!`);
        });
        this.setState({ files: this.state.files.concat(results) });
    }

    handleFileRemove(index, e){
        this.state.files.splice(index, 1);
        this.setState({ files: this.state.files});
    }

    control(props, placeholder, label){
        return [
            this.props.type === 'editor' && <TinyMCE
                name={this.props.name}
                //content="<p>This is the initial content of the editor</p>"
                config={{
                    plugins: 'autolink link image lists print preview',
                    toolbar: 'undo redo | bold italic | alignleft aligncenter alignright'
                }}
                onChange={this.handleEditorChange.bind(this)}

            />,
            this.props.type === 'select' && <FormControl
                {...props}
                placeholder={placeholder}
                value={this.state.value}
                onChange={this.handleChange.bind(this)}
            >
                {placeholder && <option value={''}>{placeholder}</option>}

                {this.props.options && this.props.options.map((option, index) => {
                    return <option key={index} value={option}>{this.props.enumNames? this.props.enumNames[index]: option}</option>
                })}
            </FormControl>,

            (this.props.type === 'text' || this.props.type === 'textarea' || this.props.type === 'date' || this.props.type === 'dateime') &&
            <FormControl
                {...props}
                placeholder={placeholder}
                value={this.state.value}
                onChange={this.handleChange.bind(this)}
            />,
            this.props.type === 'file' && [<FileReaderInput {...props} as="url" id="my-file-input"
                                                            onChange={this.handleFileAdd.bind(this)}>
                <Button>Select a file!</Button>

            </FileReaderInput>,
                <div className="row">
                    {this.state.files && this.state.files.map((result, index) => {
                        const [e, file] = result;
                        return <div key={index} className="col-md-4">
                            <div><img className="img-responsive img-rounded center-block" src={e.target.result} />
                                <input type="hidden" name={this.props.name(index)} value={e.target.result}/>
                            </div>
                            <div>
                                Name: {file.name}<i className="fa fa-remove" onClick={this.handleFileRemove.bind(this, index)}/>
                            </div>
                        </div>
                    })}
                </div>],
            this.props.type === 'checkbox' && !this.props.options && [
                <input type="hidden" name={this.props.name} value={0}/>,
                <Checkbox {...props}
                          placeholder={placeholder}
                          value={1}
                          checked={this.state.checked}
                          onChange={this.handleChange.bind(this)}>
                    {label}
                </Checkbox>],
            this.props.type === 'checkbox' && this.props.options && Object.keys(this.props.options).map((key, index) => {
                return <Checkbox {...props} name={this.props.name(index)}
                                 value={this.props.options[key]}
                                 checked={this.state.checkedList.indexOf(parseInt(this.props.options[key])) !== -1}
                                 onChange={this.handleMultiChange.bind(this, this.props.options[key], index)}
                >
                    {this.props.enumNames? this.props.enumNames[key]: this.props.options[key]}
                </Checkbox>
            }),
            this.props.type === 'radio' && <Radio {...props}
                                                  placeholder={placeholder}
                                                  value={this.state.value}
                                                  onChange={this.handleChange.bind(this)}>
                {label}
            </Radio>
        ]
    }

    render() {
        let label = this.props.noLabel === true ? null : (this.props.label || this.props.name);
        let placeholder = this.props.noPlaceholder === true ? null : (this.props.placeholder || this.props.name);
        let props = this.props;
        if (this.props.type === 'select' || this.props.type === 'textarea') {
            props = Object.assign({}, this.props, {
                componentClass: this.props.type,
                placeholder: 'select'
            })
        }
        return this.control(props, placeholder, label);
    }

}

class InputRow extends Component{



    getValidationState() {
        const length = this.state.value.length;
        if (length > 10) return 'success';
        else if (length > 5) return 'warning';
        else if (length > 0) return 'error';
        return null;
    }



    render(){
        let label = this.props.noLabel === true ? null : (this.props.label || this.props.name);
        return <FormGroup
            controlId={this.props.controlId}
            validationState={(this.props.errors && this.props.errors.length > 0)? 'error': null}
            bsClass={this.props.className}
        >
            {label && this.props.type !== 'radio' && this.props.type !== 'checkbox' &&
                <ControlLabel>{label}</ControlLabel>
            }

            {(this.props.addon || this.props.addonAfter) && <InputGroup>
                {this.props.addon &&
                <InputGroup.Addon>{this.props.addon}</InputGroup.Addon>
                }
                <Input {...this.props}/>
                {this.props.addonAfter &&
                <InputGroup.Addon>{this.props.addonAfter}</InputGroup.Addon>
                }
            </InputGroup>
            }

            {!this.props.addon && !this.props.addonAfter && <Input {...this.props}/>}



            {this.props.errors && this.props.errors.length > 0 && this.props.errors.map((error, index) => {
                return <p key={index} className="text-danger">{error}</p>
            })}
            <FormControl.Feedback />
            {this.props.help &&
                <HelpBlock>{this.props.help}</HelpBlock>
            }
        </FormGroup>
    }
}

class FilesList extends Component{

    constructor(props){
        super(props);
        this.state = {
            files: props.files,
            loading: false
        };
    }

    handleFileRemove(image, index, e){
        this.setState({loading: true});
        let url = this.props.deleteUrl+'/'+image.id;
        axios.post(url, $(e.target).serialize())
            .then( (response) => {
                this.props.onDelete && this.props.onDelete(image, index);
                FlashMessage.showSuccess('File successfully deleted');
                this.state.files.splice(index, 1);
                this.setState({loading: false, files: this.state.files})
            })
            .catch( (error) => {
                this.setState({loading: false});
            });
    }

    render(){
        return <div className="row">
            {this.state.files && this.state.files.map((image, index) => {
                return <div key={index} className="col-md-4">
                    <div>
                        <img className="img-responsive img-rounded center-block" src={image.file} />
                        <input type="hidden" name={"images["+image.id+"][id]"} value={image.id}/>
                    </div>
                    <div>
                        <i className="fa fa-remove" onClick={this.handleFileRemove.bind(this, image, index)}/>{this.props.loading && <Spinner/>}
                    </div>
                </div>
            })}
        </div>
    }
}

class ButtonRow extends Component{


    render(){
        let label = this.props.label || 'Submit';
        let type = this.props.type || 'submit';
        let classes = this.props.className || "btn btn-primary";
        return <Button type={type} className={classes} disabled={this.props.loading?true:false}>{label}
            {this.props.loading && <Spinner/>}
            </Button>
    }
}

class Form extends Component{

    constructor(){
        super()
        this.state = {
            errors: [],
            loading: false
        }
    }

    handleSubmit(e){
        if(this.props.noAjax){
            this.props.onSubmit && this.props.onSubmit(e);
        }else{
            e.preventDefault();
            let method = this.props.method || 'POST';
            this.setState({loading: true});

            axios.post(this.props.action, $(e.target).serialize())
                .then( (response) => {
                    this.props.onSubmit && this.props.onSubmit(response.data);
                    this.setState({loading: false});
                    if(this.props.successmessage){
                        FlashMessage.showSuccess(this.props.successmessage);
                    }
                    if(this.props.successredirect){
                        window.location.href = this.props.successredirect;
                    }
                })
                .catch( (error) => {
                    if(error.response.status === 422){
                        this.setState({errors: error.response.data.errors});
                    }
                    this.setState({loading: false});
                });
        }

    }

    enrichChild(child){
        return {
            model: this.props.model,
            errors: this.state.errors[child.props.name],
            loading: this.state.loading
        };
    }

    render(){
        let _this = this;
        return <form method={this.props.method || 'POST'} action={this.props.action} onSubmit={this.handleSubmit.bind(this)}>
            <ValidationErrors messages={this.state.errors}/>
            {this.props.children}
            </form>
    }
}


export {InputRow, Input, ButtonRow,Form, FilesList}