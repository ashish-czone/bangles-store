import React, { Component } from 'react';
import EventBus from 'eventing-bus'

let instance = null;

class FlashMessage extends Component {


    constructor(props) {
        super(props);
        this.state = {
            messages: []
        };
        this.type = 'danger';
        this.messageListener = this.messageListener.bind(this);
        if(!instance){
            instance = this;
        }
        return instance;
    }

    static showSuccess(message){
        instance.messageListener([{text:message, type:'success'}]);
    }

    static showError(message){
        instance.messageListener([{text:message, type:'danger'}]);
    }

    componentDidMount() {
        EventBus.on('flashMessage', this.messageListener);
    }

    messageListener(messages, type){

        this.remove();
        var newMessages = [];
        for(var i in messages){
            var message = messages[i];
            newMessages.push({
                text: message.text,
                type: (typeof message.type === 'undefined') ? 'info' : message.type,
                show: (typeof message.show === 'undefined') ? true : message.show,
                timeout: (typeof message.timeout === 'undefined') ? 3000 : message.timeout,
                important: (typeof message.important === 'undefined') ? false : message.important,
                remove(){
                    this.show = false;
                }
            });
        }

        if(type){
            this.type = type;
        }
        if(type === 'success'){
            setTimeout(
                () => this.remove(),
                1500
            )
        }
        if(type ===undefined || type === 'danger'){
            setTimeout(
                () => this.remove(),
                3000
            )
        }

        this.setState({messages: newMessages});
    }

    remove(){
        this.setState({messages: []});
    }


    render(){
        return (
            this.state.messages.length > 0 &&
                <div className="text-center" style={{position:'fixed', zIndex:10000, width: "100%"}}>
                    <div className={'alert  alert-'+this.type} style={{borderRadius:"0 0 4px 4px", margin:"0 auto", display:"inline-block"}}  role="alert">
                        {this.state.messages.map(function ( message, index) {

                            return <span key={index}>
                                {message.important &&
                                <button type="button" className="close" onClick={message.remove}>
                                    <span>&times;</span>
                                </button>
                                }
                                {message.text}
                            </span>
                        })}
                    </div>
                </div>
        );
    }
}

export default FlashMessage;